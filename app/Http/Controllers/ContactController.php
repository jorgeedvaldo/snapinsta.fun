<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessage;
use App\Support\ToolPages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class ContactController extends Controller
{
    public const MAX_MESSAGES = 3;

    public const DECAY_SECONDS = 600;

    public function send(ContactMessageRequest $request, string $locale): RedirectResponse
    {
        $back = redirect()->to(ToolPages::url('contact', $locale).'#contact-form');

        // Honeypot: real visitors never see or fill the "website" field, so bots get a fake success.
        if ($request->filled('website')) {
            return $back->with('contact_sent', true);
        }

        $key = 'contact-form:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_MESSAGES)) {
            return $back->withInput()->withErrors(['form' => __('form_e_rate')]);
        }

        try {
            Mail::to(config('services.contact_email'))->send(new ContactMessage(
                senderName: $request->string('name')->trim()->toString(),
                senderEmail: $request->string('email')->trim()->toString(),
                topic: $request->string('topic')->toString(),
                body: $request->string('message')->trim()->toString(),
                pageLocale: $locale,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return $back->withInput()->withErrors(['form' => __('form_fail', ['email' => config('services.contact_email')])]);
        }

        RateLimiter::hit($key, self::DECAY_SECONDS);

        return $back->with('contact_sent', true);
    }
}
