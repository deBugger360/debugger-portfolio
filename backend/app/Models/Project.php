<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasPublicMedia;
    use HasSlug;
    use Ordered;
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'description',
        'cover_image',
        'project_url',
        'source_url',
        'category',
        'status',
        'is_featured',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)
            ->withTimestamps();
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->cover_image);
    }
}
