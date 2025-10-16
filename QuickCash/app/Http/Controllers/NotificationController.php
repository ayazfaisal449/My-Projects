<?php
// app/Http/Controllers/NotificationController.php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(15);
        $role          = auth()->user()->getRoleNames()->first();
        // Mark as read when viewing the page (optional)
        auth()->user()->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications', 'role'));
    }

    public function markAsRead($id)
    {
        auth()->user()->unreadNotifications->where('id', $id)->markAsRead();

        return back()->with('success', 'Notification marked as read');
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read');
    }

    public function clearAll()
    {
        auth()->user()->notifications()->delete();

        return back()->with('success', 'All notifications cleared');
    }
}
