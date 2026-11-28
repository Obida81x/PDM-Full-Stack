<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One tracked page view (see TrackController and Analytics).
 */
class Visit extends Model
{
    public const UPDATED_AT = null; // only created_at exists

    protected $fillable = ['visitor', 'path', 'lang', 'referrer', 'device', 'browser', 'country'];
}
