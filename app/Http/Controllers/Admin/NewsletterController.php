<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterPromotional;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(20);
        $activeCount = NewsletterSubscriber::where('is_active', true)->count();
        $totalCount = NewsletterSubscriber::count();

        return view('admin.newsletter.index', compact('subscribers', 'activeCount', 'totalCount'));
    }

    public function create()
    {
        return view('admin.newsletter.create');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:50000'],
        ]);

        $subscribers = NewsletterSubscriber::where('is_active', true)->get();

        if ($subscribers->isEmpty()) {
            return redirect()->route('admin.newsletter.index')->with('error', 'No active subscribers.');
        }

        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->queue(
                new NewsletterPromotional($subscriber, $validated['subject'], $validated['body'])
            );
        }

        return redirect()->route('admin.newsletter.index')
            ->with('success', "Promotional email queued for {$subscribers->count()} subscribers.");
    }

    public function destroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber removed.');
    }
}
