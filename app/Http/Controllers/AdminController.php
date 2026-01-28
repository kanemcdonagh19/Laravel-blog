<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $users = \App\Models\User::withCount('posts')->orderBy('created_at', 'desc')->get();
        $totalPosts = \App\Models\Post::count();

        return view('admin.dashboard', compact('users', 'totalPosts'));
    }

    public function resetPassword(Request $request, $userId)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'new_password' => 'required|min:6',
        ]);

        $user = \App\Models\User::findOrFail($userId);
        $user->password = bcrypt($request->new_password);
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('success', "Password reset for {$user->name}");
    }

    public function deleteUser($userId)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'You cannot delete yourself!');
        }

        $userName = $user->name;
        $user->posts()->delete(); // Delete user's posts
        $user->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "User {$userName} and their posts have been deleted");
    }

    public function toggleAdmin($userId)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Prevent removing your own admin status
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'You cannot remove your own admin status!');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        $status = $user->is_admin ? 'granted' : 'revoked';
        return redirect()->route('admin.dashboard')
            ->with('success', "Admin access {$status} for {$user->name}");
    }
}
