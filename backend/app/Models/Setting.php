<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row of the key / value settings store (see SiteContent for the `site` document).
 */
class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];
}
