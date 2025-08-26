<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactUs extends Controller
{
    public function show()
    {
        return view('contactus');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);
        Contact::create($validated);
        // Here you would typically handle the form submission, e.g., save to database or send an email

        return redirect()->route('contact.show')->with('success', 'Message sent successfully!');
    }   
}
