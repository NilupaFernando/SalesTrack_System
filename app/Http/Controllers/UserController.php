<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function __construct()
    {
        // ✅ Only allow Users
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->role === 'user') {
                return $next($request);
            }
            abort(403, 'Unauthorized Access');
        });
    }

    public function dashboard()
    {
        return view('user.dashboard'); // Create resources/views/User/dashboard.blade.php
    }
}
