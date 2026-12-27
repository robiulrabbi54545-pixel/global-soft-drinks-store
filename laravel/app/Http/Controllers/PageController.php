<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\MailNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private MailNotificationService $mailer) {}

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $record = ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'status' => ContactMessage::STATUS_NEW,
        ]);

        $sent = $this->mailer->sendContactNotification($record);

        return back()->with('success', $sent
            ? 'Thank you for reaching out! Your message has been received and our team has been notified.'
            : 'Your message has been saved safely in our inbox. Note: automated email delivery is not configured yet, so please expect a reply once our mail server is connected.');
    }

    public function faq(): View
    {
        return view('pages.faq');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function shipping(): View
    {
        return view('pages.shipping');
    }

    public function refunds(): View
    {
        return view('pages.refunds');
    }
}
