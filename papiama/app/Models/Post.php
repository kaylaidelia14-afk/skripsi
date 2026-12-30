<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Post extends Model
{
    protected $fillable = [
        'instagram_account_id',
        'category_id',
        'ig_media_id',
        'media_type',
        'media_product_type',
        'format',
        'caption',
        'caption_length',
        'permalink',
        'thumbnail_url',
        'posted_at',
        'category_locked',
        'views',
        'reach',
        // Kolom DB posts.engagement_rate dipertahankan untuk kompatibilitas skema;
        // nilainya menyimpan ERR (Engagement Rate by Reach) = ((likes + comments + shares + saves) / reach) * 100.
        'engagement_rate',
    ];

    protected function casts(): array
    {
        return [
            'posted_at' => 'datetime',
            'category_locked' => 'boolean',
            'engagement_rate' => 'float',
        ];
    }

    public function instagramAccount(): BelongsTo
    {
        return $this->belongsTo(InstagramAccount::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function hashtags(): BelongsToMany
    {
        return $this->belongsToMany(Hashtag::class);
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(PostMetric::class);
    }

    public function latestMetric(): HasOne
    {
        return $this->hasOne(PostMetric::class)->latestOfMany('date');
    }

    public function recommendations(): BelongsToMany
    {
        return $this->belongsToMany(Recommendation::class);
    }
}
