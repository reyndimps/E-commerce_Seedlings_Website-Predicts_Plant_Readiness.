<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  ...$guards
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Set comprehensive no-cache headers to prevent back button access
                $redirectResponse = null;
                
                if ($user->role === 'admin') {
                    $redirectResponse = redirect('/admin-dashboard');
                } else {
                    $redirectResponse = redirect('/');
                }
                
                // Add headers to prevent caching of the redirect
                $redirectResponse->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private');
                $redirectResponse->headers->set('Pragma', 'no-cache');
                $redirectResponse->headers->set('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
                $redirectResponse->headers->set('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT');
                $redirectResponse->headers->set('Vary', '*');
                
                return $redirectResponse;
            }
        }

        // If not authenticated, add headers to prevent caching of login/register pages
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
        
        return $response;
    }
}