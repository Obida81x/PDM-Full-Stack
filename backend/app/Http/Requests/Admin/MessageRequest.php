<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;

/**
 * Inbox update: mark a message as read / unread.
 */
class MessageRequest extends ApiRequest
{
    public function rules(): array
    {
        return ['read' => ['required', 'boolean']];
    }
}
