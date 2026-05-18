<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function create()
{
    return view('admin.notifications.create');
}

 public function sendNotification(Request $request)
{
    $request->validate([
        'title' => 'required',
        'message' => 'required',
        'type' => 'required',
        'target_type' => 'required'
    ]);

    $notification = Notification::create([
        'title' => $request->title,
        'message' => $request->message,
        'type' => $request->type,
        'sender_id' => auth()->id(),
        'target_type' => $request->target_type
    ]);

    // 👉 VENDORS
    if ($request->target_type == 'vendor') {

        $vendors = Vendor::all();

        foreach ($vendors as $vendor) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'vendor_id' => $vendor->id,   // ✅ FIXED
                'user_id' => null,
                'is_read' => 0
            ]);
        }
    }

    // 👉 USERS
    elseif ($request->target_type == 'user') {

        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'user_id' => $user->id,
                'vendor_id' => null,   // ✅ FIXED
                'is_read' => 0
            ]);
        }
    }

    return redirect()->back()->with('success', 'Notification sent successfully!');
}

public function markAsRead($id)
{
   
    NotificationUser::where('id', $id)->update([
        'is_read' => 1
    ]);

    return response()->json(['success' => true]);
}


}
