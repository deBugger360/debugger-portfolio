<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_title',
        'owner_name',
        'designation',
        'short_bio',
        'contact_email',
        'hero_eyebrow',
        'hero_headline',
        'hero_intro',
        'hero_primary_cta_label',
        'hero_primary_cta_url',
        'hero_secondary_cta_label',
        'hero_secondary_cta_url',
        'hero_micro_line',
        'cta_heading',
        'cta_subtitle',
        'cta_button_label',
        'cta_button_url',
        'is_available',
        'availability_text',
        'social_links',
        'footer_text',
        'copyright_year',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'social_links' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }
}
