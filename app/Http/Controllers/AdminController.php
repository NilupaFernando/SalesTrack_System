<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->role === 'admin') {
                return $next($request);
            }
            abort(403, 'Unauthorized Access');
        });
    }

    public function dashboard()
    {
        // Fetch the most recent five users
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();

        // Fetch the active user count
        $activeUserCount = User::count();

        // Fetch real dashboard stats
        $totalRevenue = $this->getTotalRevenue();
        $invoiceCount = $this->getInvoiceCount();
        $growthRate = $this->getGrowthRate();

        // Fetch the most recent five invoices
        $recentInvoices = $this->getRecentInvoices();

        return view('admin.dashboard', compact(
            'recentUsers',
            'activeUserCount',
            'totalRevenue',
            'invoiceCount',
            'growthRate',
            'recentInvoices'
        ));
    }

    // Get total revenue (sum of all invoice advances)
    protected function getTotalRevenue()
    {
        return \App\Models\Invoice::sum('advance');
    }

    // Get total invoice count
    protected function getInvoiceCount()
    {
        return \App\Models\Invoice::count();
    }

    // Get growth rate (percentage change in invoice count from previous month)
    protected function getGrowthRate()
    {
        $now = now();
        $currentMonthCount = \App\Models\Invoice::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();
        $lastMonth = $now->copy()->subMonth();
        $lastMonthCount = \App\Models\Invoice::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();

        if ($lastMonthCount == 0) {
            return $currentMonthCount > 0 ? 100 : 0;
        }
        return round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 2);
    }

    public function registerUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,user',
            'password' => 'required|string|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return response()->json(['success' => true]);
    }

    public function recentUsers()
    {
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.partials.recent-users', compact('recentUsers'));
    }

    public function activeUsers()
    {
        $activeUsers = User::all(); // Fetch all users

        return view('admin.partials.active-users', compact('activeUsers'));
    }

    // Get the most recent five invoices with user and shop info
    protected function getRecentInvoices()
    {
        return \App\Models\Invoice::with(['shop', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }
}
