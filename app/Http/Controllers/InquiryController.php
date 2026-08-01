<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Handles submissions from the landing page contact/booking form.
 */
class InquiryController extends Controller
{
    /**
     * Validate (via StoreInquiryRequest), save the inquiry, and send the
     * visitor back to the contact section with a thank-you message.
     */
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        // Spam trap: the form has a hidden "website" field that humans never
        // see (and never fill). If it has a value, a bot submitted the form —
        // pretend it worked, but don't save anything.
        if ($request->filled('website')) {
            return $this->backToContactWithThanks();
        }

        $inquiry = Inquiry::create($request->validated());

        // Also written to storage/logs/laravel.log, so submissions are easy
        // to spot even before email notifications exist.
        Log::info('New service inquiry received', $inquiry->only(['id', 'name', 'phone', 'service']));

        Mail::to(config('site.inquiry_email'))->send(new InquiryReceived($inquiry));

        return $this->backToContactWithThanks();
    }

    /**
     * Redirect to the contact section (#contact) with a success message.
     * The message is displayed by contact.blade.php via session('success').
     */
    private function backToContactWithThanks(): RedirectResponse
    {
        return redirect(route('home').'#contact')
            ->with('success', "Thanks! We've received your inquiry and will get back to you as soon as possible.");
    }
}
