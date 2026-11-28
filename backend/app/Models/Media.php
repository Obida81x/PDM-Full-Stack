<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

/**
 * An image in the media library (the file is stored in public/uploads/media).
 */
class Media extends Model
{
    use HasUlids;

    protected $table = 'media';

    protected $fillable = ['file', 'name', 'size'];

    /** Public address of the file. */
    public function url(): string
    {
        return '/uploads/media/' . $this->file;
    }

    /** Shape the dashboard library expects. */
    public function toPanel(): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url(),
            'name' => $this->name,
            'size' => $this->size,
            'createdAt' => $this->created_at->toIso8601String(),
        ];
    }
}
