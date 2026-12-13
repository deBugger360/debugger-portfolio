<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'identity' => [
                'site_title' => $this->site_title,
                'owner_name' => $this->owner_name,
                'designation' => $this->designation,
                'short_bio' => $this->short_bio,
                'contact_email' => $this->contact_email,
            ],
            'hero' => [
                'eyebrow' => $this->hero_eyebrow,
                'headline' => $this->hero_headline,
                'intro' => $this->hero_intro,
                'primary_cta' => [
                    'label' => $this->hero_primary_cta_label,
                    'url' => $this->hero_primary_cta_url,
                ],
                'secondary_cta' => [
                    'label' => $this->hero_secondary_cta_label,
                    'url' => $this->hero_secondary_cta_url,
                ],
                'micro_line' => $this->hero_micro_line,
            ],
            'cta' => [
                'heading' => $this->cta_heading,
                'subtitle' => $this->cta_subtitle,
                'button_label' => $this->cta_button_label,
                'button_url' => $this->cta_button_url,
            ],
            'availability' => [
                'is_available' => $this->is_available,
                'text' => $this->availability_text,
            ],
            'social_links' => $this->social_links ?? [],
            'footer' => [
                'text' => $this->footer_text,
                'copyright_year' => $this->copyright_year,
            ],
            'seo' => [
                'title' => $this->seo_title,
                'description' => $this->seo_description,
            ],
        ];
    }
}

