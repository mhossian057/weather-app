<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email:rfc', 'max:180'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $contact = Contact::create($validated + [
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('mail.admin_address'))->send(new ContactReceived($contact));
        } catch (\Throwable $e) {
            Log::error('Contact mail failed: ' . $e->getMessage());
        }

        return back()
            ->with('contact_status', 'Thanks! Your message has been received.')
            ->withFragment('contact');
    }
}
