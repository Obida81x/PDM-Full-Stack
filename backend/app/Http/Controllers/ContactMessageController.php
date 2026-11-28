<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Receives the website contact form: saves it to the dashboard inbox and e-mails it to the site address.
 */
class ContactMessageController extends Controller
{
    // ───────── Store ─────────
    public function store(ContactRequest $request)
    {
        $message = ContactMessage::create($request->validated());
        $this->notify($message);

        return response()->json(['message' => 'تم إرسال رسالتك بنجاح! سنتواصل معك قريبا.'], 201);
    }
    // ───────── End of Store ─────────

    // ───────── Notify ─────────
    /** Sends the e-mail copy. A mail failure must never lose the message (it is already saved), so it is only logged. */
    private function notify(ContactMessage $message): void
    {
        $to = SiteContent::get()['contact']['email'] ?? null;
        if (!$to) {
            return;
        }

        try {
            Mail::raw(
                "الاسم: {$message->name}\nالبريد: {$message->email}\nالموضوع: {$message->subject}\n\n{$message->message}",
                fn ($mail) => $mail->to($to)->replyTo($message->email, $message->name)->subject('رسالة جديدة من الموقع')
            );
        } catch (Throwable $e) {
            Log::warning('Contact e-mail was not sent: ' . $e->getMessage());
        }
    }
    // ───────── End of Notify ─────────
}
