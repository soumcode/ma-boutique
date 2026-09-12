<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->notifications;

        $unreadCount = auth()->user()->unreadNotifications()->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
        ));
    }

    public function read(string $id): RedirectResponse
    {
        $notification = auth()->user()
            ->notifications
            ->findOrFail($id);

        $notification->markAsRead();

        return redirect()
            ->route('notifications.index');
    }

    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->route('notifications.index');
    }
}
