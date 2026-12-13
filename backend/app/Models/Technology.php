<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technology extends Model
{
    use HasSlug;
    use Ordered;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'sort_order',
    ];

    protected function slugSource(): string
    {
        return 'name';
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)
            ->withTimestamps();
    }
}
