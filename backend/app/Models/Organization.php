<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasPublicMedia;
    use HasSlug;
    use Ordered;
    use Publishable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'is_reversed_logo',
        'website_url',
        'role',
        'started_at',
        'ended_at',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_reversed_logo' => 'boolean',
            'started_at' => 'date',
            'ended_at' => 'date',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->logo);
    }
}
