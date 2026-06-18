<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the FAQ page.
     */
    public function faq()
    {
        return view('frontend.pages.faq');
    }

    /**
     * Display the Privacy Policy page.
     */
    public function privacy()
    {
        return view('frontend.pages.privacy');
    }

    /**
     * Display the Terms of Service page.
     */
    public function terms()
    {
        return view('frontend.pages.terms');
    }

    /**
     * Display the Contact Us page.
     */
    public function contact()
    {
        return view('frontend.pages.contact');
    }

    /**
     * Handle Contact Us form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        ContactMessage::create([
            'user_id' => auth()->id(), // null if guest
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'open',
            'is_read' => false,
        ]);

        return back()->with('success', 'Your contact message has been sent successfully. We will get back to you shortly!');
    }
}
