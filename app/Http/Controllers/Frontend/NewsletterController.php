<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing) {
            if ($existing->is_active) {
                return redirect()->back()->with('info', 'You are already subscribed to our newsletter.');
            }

            $existing->update([
                'is_active' => true,
                'token' => \Illuminate\Support\Str::random(64),
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]);

            Mail::to($existing->email)->queue(new NewsletterWelcome($existing));

            return redirect()->back()->with('success', 'Welcome back! You have been re-subscribed.');
        }

        $subscriber = NewsletterSubscriber::create([
            'email' => $validated['email'],
            'name' => $validated['name'] ?? null,
            'is_active' => true,
            'subscribed_at' => now(),
        ]);

        Mail::to($subscriber->email)->queue(new NewsletterWelcome($subscriber));

        return redirect()->back()->with('success', 'Thank you for subscribing! Check your inbox for a welcome offer.');
    }

    public function unsubscribe($token)
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();

        $subscriber->update([
            'is_active' => false,
            'unsubscribed_at' => now(),
            'token' => \Illuminate\Support\Str::random(64),
        ]);

        return redirect()->route('home')->with('info', 'You have been unsubscribed successfully.');
    }
}
