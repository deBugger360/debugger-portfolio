<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use App\Models\Concerns\Ordered;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasPublicMedia;
    use Ordered;
    use Publishable;

    protected $fillable = [
        'author_name',
        'author_role',
        'organization',
        'content',
        'avatar',
        'sort_order',
        'status',
    ];

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->publicMediaUrl($this->avatar);
    }
}
