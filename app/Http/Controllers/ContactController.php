<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact(Request $request){
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6',
            // 'subject' => 'required|in:General Inquiry,Support,Feedback',
            'message' => 'required',
            // 'terms' => 'accepted'
        ]);

        // return $request->all();

        return back()->with('success', 'Form submitted successfully!');
    }
}
