<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostMetric extends Model
{
    protected $fillable = [
        'post_id',
        'date',
        'views',
        'reach',
        'likes',
        'comments',
        'shares',
        'saves',
        'avg_watch_ms',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
