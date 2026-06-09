<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $user->update(['status' => $validated['status']]);

        ActivityLog::log('Updated User Status', "Updated status of {$user->name} to {$validated['status']}");

        return redirect()->route('admin.users.index')
            ->with('success', 'User status updated successfully.');
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')
            ->recent()
            ->paginate(30);

        return view('admin.activity-logs', compact('logs'));
    }
}
