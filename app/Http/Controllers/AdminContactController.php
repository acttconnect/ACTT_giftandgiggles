<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function index(Request $request)
    {

        $stats = [
            'total' => ContactMessage::count(),
            'unread' => ContactMessage::where('is_read', 0)->count(),
            'replied' => ContactMessage::where('is_read', 1)->count(),
        ];


        $filter = $request->get('filter');
        $messages = ContactMessage::when($filter == 'unread', function($q) {
            return $q->where('is_read', 0);
        })->when($filter == 'read', function($q) {
            return $q->where('is_read', 1);
        })->latest()->get();

        return view('dashboard.contact.index', compact('messages', 'stats'));
    }

  public function markAsRead($id) {
    $message = \App\Models\ContactMessage::findOrFail($id);
    $message->is_read = 1; // Mark as Read
    $message->save();

    return redirect()->route('contact.index')->with('success', 'Message marked as read.');
}
}