<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Link extends Model
{
    protected $fillable = [
        'original_url',
        'short_code',
        'click_count',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function clickLogs()
    {
        return $this->hasMany(ClickLog::class);
    }

    public function isExpired(): bool
    {
        if (is_null($this->expires_at)) {
            return false;
        }
        return Carbon::now()->greaterThan($this->expires_at);
    }
}