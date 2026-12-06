<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountMetric extends Model
{
    protected $fillable = [
        'instagram_account_id',
        'date',
        'followers_count',
        'new_followers',
        'reach',
        'views',
        'profile_views',
        'website_clicks',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function instagramAccount(): BelongsTo
    {
        return $this->belongsTo(InstagramAccount::class);
    }
}
