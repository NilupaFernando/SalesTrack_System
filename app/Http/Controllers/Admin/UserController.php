<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name', 'asc')->get(); // Fetch all users in ascending order by name
        return view('admin.users', compact('users'));
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete user.']);
        }
    }

    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'role' => 'required|in:admin,driver,user',
            ]);

            $user->update($validated);
            return response()->json(['success' => true, 'message' => 'User updated successfully.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update user.'], 500);
        }
    }

    public function filterUsers(Request $request)
    {
        try {
            $query = User::query();

            // Filter by role if provided and not empty
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            // Search by name or email if provided
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $users = $query->orderBy('name', 'asc')->get(); // Order users by name in ascending order

            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to filter users.'], 500);
        }
    }
}
