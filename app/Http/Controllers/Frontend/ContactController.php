<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormAdmin;
use App\Mail\ContactFormConfirmation;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create($validated);

        Mail::to(config('mail.from.address'))->queue(
            new ContactFormAdmin($validated['name'], $validated['email'], $validated['subject'], $validated['message'])
        );

        Mail::to($validated['email'])->queue(
            new ContactFormConfirmation($validated['name'], $validated['subject'], $validated['message'])
        );

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully. Check your email for a confirmation.');
    }
}
