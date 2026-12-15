<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSlug;
    use Ordered;
    use Publishable;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'full_description',
        'icon',
        'sort_order',
        'status',
    ];
}
