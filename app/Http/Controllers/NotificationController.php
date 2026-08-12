<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->appNotifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markRead(AppNotification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['read_at' => now()]);

        if ($notification->url) {
            return redirect($notification->url);
        }

        return back();
    }

    public function markAllRead()
    {
        auth()->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);
        return back();
    }
}
