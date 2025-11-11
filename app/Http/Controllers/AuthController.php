<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required','string','email','max:255', Rule::unique('users','email')->whereNotNull('email_verified_at')],
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Reuse any existing unverified account for this email
            $user = User::where('email', $request->email)
                        ->whereNull('email_verified_at')
                        ->first();

            if ($user) {
                $user->update([
                    'name' => $request->name,
                    'password' => Hash::make($request->password),
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'role' => $user->role ?: 'customer',
                    'is_active' => false
                ]);
            } else {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'role' => 'customer', // Default role
                    'is_active' => false
                ]);
            }

            $emailSent = true;
            try {
                // Send email verification code via SMTP
                $this->sendVerificationEmail($user);
            } catch (\Throwable $mailError) {
                // Do not fail registration if mail server is unreachable
                $emailSent = false;
            }

            return response()->json([
                'success' => true,
                'user' => $user,
                'email_sent' => $emailSent,
                'message' => $emailSent
                    ? 'Registration successful. Verification code sent.'
                    : 'Registration successful. Email currently unavailable; use Resend code on the next screen.'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send a 6-digit verification code to user's email and store it in cache (10 mins)
     */
    protected function sendVerificationEmail(User $user): void
    {
        $code = (string) random_int(100000, 999999);
        Cache::put('verify_' . strtolower($user->email), $code, now()->addMinutes(10));

        // Send using a simple Blade view
        Mail::send('emails.verify', [
            'name' => $user->name,
            'code' => $code
        ], function ($message) use ($user) {
            $message->to($user->email, $user->name)
                ->subject('Your Efres Seedlings Email Verification Code');
        });
    }

    /**
     * Send password reset code to user's email (web session flow)
     */
    public function sendPasswordResetCodeWeb(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        $code = (string) random_int(100000, 999999);
        Cache::put('reset_' . strtolower($user->email), $code, now()->addMinutes(10));

        try {
            Mail::send('emails.password-reset', [
                'name' => $user->name,
                'code' => $code
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Your Efres Seedlings Password Reset Code');
            });
        } catch (\Throwable $e) {
            // ignore mail transport failures
        }

        return redirect()->route('password.verify_code')->with('status', 'Reset code sent to your email. It expires in 10 minutes.')->with('email', $request->email);
    }

    /**
     * Show verify code page (reuse verify-email page)
     */
    public function showVerifyCodePage(Request $request)
    {
        $email = $request->session()->get('email') ?? $request->get('email');
        if (!$email) {
            return redirect()->route('password.send_code');
        }
        
        return view('auth.verify-email', [
            'email' => $email,
            'isPasswordReset' => true
        ]);
    }

    /**
     * Verify reset code and redirect to password reset page
     */
    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|digits:6'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['verification_code' => 'User not found.'])->withInput();
        }

        $cachedCode = Cache::get('reset_' . strtolower($user->email));
        if (!$cachedCode) {
            return back()->withErrors(['verification_code' => 'Reset code expired. Please resend.'])->withInput();
        }

        if ($cachedCode !== $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Invalid reset code.'])->withInput();
        }

        // Store verified code in session for password reset
        $request->session()->put('verified_reset_code', $request->verification_code);
        $request->session()->put('reset_email', $request->email);

        return redirect()->route('password.reset');
    }

    /**
     * Show reset password page
     */
    public function showResetPasswordPage(Request $request)
    {
        $email = $request->session()->get('reset_email');
        $resetCode = $request->session()->get('verified_reset_code');
        
        if (!$email || !$resetCode) {
            return redirect()->route('password.send_code');
        }

        return view('auth.reset-password', [
            'email' => $email,
            'reset_code' => $resetCode
        ]);
    }

    /**
     * Reset password using code (web session flow)
     */
    public function resetPasswordWeb(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'reset_code' => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        // Verify the code from session matches the submitted code
        $sessionCode = $request->session()->get('verified_reset_code');
        if (!$sessionCode || $sessionCode !== $request->reset_code) {
            return back()->withErrors(['reset_code' => 'Invalid or expired reset code'])->withInput();
        }

        // Check if the new password is the same as the current password
        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The new password must be different from your current password.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();
        
        // Clear all reset-related session data and cache
        Cache::forget('reset_' . strtolower($user->email));
        $request->session()->forget(['verified_reset_code', 'reset_email']);

        return redirect('/login')->with('password_reset_success', 'Password has been reset successfully!');
    }

    /**
     * Resend verification code endpoint
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        if ($user->email_verified_at) {
            return response()->json(['success' => true, 'message' => 'Email already verified']);
        }

        $emailSent = true;
        try {
            $this->sendVerificationEmail($user);
        } catch (\Throwable $e) {
            // Still consider it successful since the code is cached; just inform about mail issue
            $emailSent = false;
        }

        return response()->json([
            'success' => true,
            'message' => $emailSent ? 'Verification code resent' : 'Verification code generated, but email service is unavailable. Try again shortly.'
        ]);
    }

    /**
     * Verify email with code endpoint
     */
    public function verifyEmailCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|digits:6'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $cachedCode = Cache::get('verify_' . strtolower($user->email));
        if (!$cachedCode) {
            return response()->json(['success' => false, 'message' => 'Verification code expired. Please resend.'], 422);
        }

        if ($cachedCode !== $request->verification_code) {
            return response()->json(['success' => false, 'message' => 'Invalid verification code'], 422);
        }

        // Mark as verified and clear cached code
        $user->email_verified_at = now();
        $user->is_active = true;
        $user->save();
        Cache::forget('verify_' . strtolower($user->email));

        // Optionally issue token after verification
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully',
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Web (session) email verification: verifies the code and logs the user in.
     */
    public function verifyEmailWeb(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|digits:6'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['verification_code' => 'User not found.'])->withInput();
        }

        $cachedCode = Cache::get('verify_' . strtolower($user->email));
        if (!$cachedCode) {
            return back()->withErrors(['verification_code' => 'Verification code expired. Please resend.'])->withInput();
        }

        if ($cachedCode !== $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Invalid verification code.'])->withInput();
        }

        // Mark verified
        $user->email_verified_at = now();
        $user->is_active = true;
        $user->save();
        Cache::forget('verify_' . strtolower($user->email));

        // Log into web session
        Auth::login($user, true);
        $request->session()->regenerate();

        // Redirect by role
        if ($user->role === 'admin') {
            return redirect('/admin-dashboard');
        }
        return redirect('/');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if (!$user->email_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your email to continue'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Account is deactivated'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $token,
            'message' => 'Login successful'
        ]);
    }

    public function logout(Request $request)
    {
        try {
            // Handle API logout (Sanctum token)
            if ($request->user() && $request->user()->currentAccessToken()) {
                $request->user()->currentAccessToken()->delete();
            }

            // Handle web logout (session)
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed'
            ], 500);
        }
    }

    /**
     * Web-based login for session authentication
     */
    public function webLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if user is verified and active
            if (!$user->email_verified_at) {
                // Issue a fresh verification code then redirect to verification page
                try {
                    $this->sendVerificationEmail($user);
                } catch (\Throwable $mailError) {
                    // Ignore mail transport errors; page has Resend option
                }

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->to('/verify-email?email=' . urlencode($user->email));
            }

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Account is deactivated.']);
            }

            // Store user data in session
            $request->session()->put('user_role', $user->role);
            $request->session()->put('user_id', $user->id);

            // Redirect based on role
            if ($user->role === 'admin') {
                return redirect('/admin-dashboard');
            } else {
                // Regular users stay on the homepage
                return redirect('/');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    /**
     * Web-based logout for session authentication
     */
    public function webLogout(Request $request)
    {
        try {
            // Only clear current access token (faster than clearing all tokens)
            if ($request->user() && $request->user()->currentAccessToken()) {
                $request->user()->currentAccessToken()->delete();
            }
            
            // Logout from web session
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // For AJAX requests, return JSON response immediately
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Logged out successfully'
                ], 200, [
                    'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
                    'Pragma' => 'no-cache',
                    'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
                ]);
            }
            
            // For regular requests, redirect
            $response = redirect('/')->with('message', 'Logged out successfully');
            $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
            
            return $response;
            
        } catch (\Exception $e) {
            // Even if logout fails, clear the session and redirect
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Logged out successfully'
                ], 200);
            }
            
            return redirect('/');
        }
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }

    // Legacy methods for backward compatibility (deprecated)
    public function registerFarmer(Request $request)
    {
        // Set role to admin for farmers
        $request->merge(['role' => 'admin']);
        return $this->register($request);
    }

    public function registerCustomer(Request $request)
    {
        // Set role to customer
        $request->merge(['role' => 'customer']);
        return $this->register($request);
    }

    public function loginFarmer(Request $request)
    {
        return $this->login($request);
    }

    public function loginCustomer(Request $request)
    {
        return $this->login($request);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
                'phone' => 'sometimes|string|max:20'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update user profile
            $user->update($request->only(['name', 'email', 'phone']));

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check current password
            \Log::info('Password change attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'current_password_provided' => $request->current_password,
                'current_password_length' => strlen($request->current_password),
                'new_password' => $request->new_password,
                'new_password_confirmation' => $request->new_password_confirmation
            ]);
            
            if (!Hash::check($request->current_password, $user->password)) {
                \Log::warning('Password change failed: Current password incorrect', [
                    'user_id' => $user->id,
                    'provided_password' => $request->current_password
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 422);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing password: ' . $e->getMessage()
            ], 500);
        }
    }
}
 