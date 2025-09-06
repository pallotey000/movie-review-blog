<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{   
    // Show all contact messages (for admin)
    public function index()
    {
        $contacts = Contact::latest()->paginate(10); // Fetch messages
        return view('contacts.index', compact('contacts'));
    }

    // Show contact form (public)
    public function create() {
        return view('contacts.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.create')->with('success','Message sent!');
    }

    public function show(Contact $contact) {
        return view('contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact) {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success','Message deleted!');
    }
}
