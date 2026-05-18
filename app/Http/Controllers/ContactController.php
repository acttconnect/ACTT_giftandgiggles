<?php
namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{  
    public function index()
    {
        return view('frontend.contact.index');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required|min:10',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Your message has been sent successfully!');
    } 
        public function markRead($id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->is_read = 1;
        $msg->save();
    
        return redirect()->back()->with('success', 'Message marked as read');
    }

    
}