<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            // For AJAX requests, don't invalidate the session to prevent logout
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized - Please login'
                ], 401);
            }
            
            // Only clear sessions for non-AJAX requests
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('message', 'Please login to continue');
        }

        $user = auth()->user();

        // Verify role
        if ($user->role !== $role) {
            // For AJAX requests, don't invalidate the session to prevent logout
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden - Insufficient permissions'
                ], 403);
            }
            
            // Only clear sessions for non-AJAX requests
            if ($role === 'admin') {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            
            return redirect('/')->with('message', 'Access denied');
        }

        // Store authentication state in session for JavaScript access
        $request->session()->put('authenticated_role', $role);
        $request->session()->put('last_activity', time());

        // Add comprehensive no-cache headers for sensitive pages
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
        $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT');
        $response->headers->set('Vary', '*');
        
        // Additional security headers
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        return $response;
    }
}
