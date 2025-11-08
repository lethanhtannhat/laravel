<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSessionCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the custom session key 'is_admin_logged_in' is set and true
        if ($request->session()->get('is_admin_logged_in') !== true) {
            // Redirect them to the login form with an error message
            return redirect()->route('admin.login.form')->with('error', 'Please log in as an administrator to access this area.');
        }

        return $next($request);
    }
}