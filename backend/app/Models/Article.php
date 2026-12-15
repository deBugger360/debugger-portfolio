<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasPublicMedia;
    use HasSlug;
    use Ordered;
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_image',
        'external_url',
        'category',
        'is_featured',
        'reaction_count',
        'sort_order',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
        'canonical_url',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->cover_image);
    }
}
