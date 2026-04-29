<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function show($id)
    {
        $notification = Notification::findOrFail($id);

        // marquer comme lu
        $notification->is_read = 1;
        $notification->save();

        return redirect()->back();
    }
}