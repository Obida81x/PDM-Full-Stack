<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

/**
 * A message sent through the website contact form.
 */
class ContactMessage extends Model
{
    use HasUlids;

    protected $fillable = ['name', 'email', 'subject', 'message', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];

    /** Shape the dashboard inbox expects. */
    public function toPanel(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'createdAt' => $this->created_at->toIso8601String(),
            'read' => $this->is_read,
        ];
    }
}
