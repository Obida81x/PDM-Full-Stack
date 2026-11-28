<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MessageRequest;
use App\Models\ContactMessage;

/**
 * Dashboard inbox for the contact-form messages.
 */
class MessageController extends Controller
{
    // ───────── Index ─────────
    /** Newest first. */
    public function index()
    {
        return response()->json(ContactMessage::latest()->get()->map->toPanel()->values());
    }
    // ───────── End of Index ─────────

    // ───────── Update ─────────
    /** Mark as read / unread. */
    public function update(MessageRequest $request, ContactMessage $message)
    {
        $message->update(['is_read' => $request->boolean('read')]);

        return response()->json($message->toPanel());
    }
    // ───────── End of Update ─────────

    // ───────── Destroy ─────────
    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->noContent();
    }
    // ───────── End of Destroy ─────────
}
