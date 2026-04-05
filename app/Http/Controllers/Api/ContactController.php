<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ContactInfoResource;
use App\Http\Requests\Api\ContactFormRequest;
use App\Repositories\Contracts\ContactRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository,
        private readonly SettingRepositoryInterface $settings,
    ) {}

    public function show(): ContactInfoResource|JsonResponse
    {
        $contact = $this->repository->get();

        if (! $contact) {
            return response()->json(['message' => 'Contact info not configured yet.'], 404);
        }

        return new ContactInfoResource($contact);
    }

    public function submit(ContactFormRequest $request): JsonResponse
    {
        $recipientEmail = $this->settings->get('contact_form_email')
            ?? $this->repository->get()?->email
            ?? config('mail.from.address');

        \Mail::raw(
            "Name: {$request->name}\nEmail: {$request->email}\nPhone: {$request->phone}\n\nMessage:\n{$request->message}",
            function ($mail) use ($request, $recipientEmail) {
                $mail->to($recipientEmail)
                    ->subject("New Contact Form: {$request->subject}");
            }
        );

        return response()->json([
            'message' => 'Your message has been sent successfully.',
        ]);
    }
}
