<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Marquer une notification comme lue
    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();
        $notification->update(['lu' => true]);
        return back();
    }

    // Marquer toutes comme lues
    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
                    ->where('lu', false)
                    ->update(['lu' => true]);
        return back()->with('success', 'Toutes les notifications ont été lues !');
    }

    // Supprimer une notification
    public function destroy($id)
    {
        Notification::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->delete();
        return back();
    }
}