<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifikasi()
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('notifications.index', compact('notifications'));
    }

    public function show(Notifikasi $notification)
    {
        $this->authorize('view', $notification);

        $notification->update(['sudah_dibaca' => true]);

        if ($notification->url) {
            return redirect($notification->url);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead()
    {
        auth()->user()->notifikasi()->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return redirect(url()->previous() ?? route('notifications.index'))
            ->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
