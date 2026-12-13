<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Auto-populates a model's slug from its source attribute when omitted on creation.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model): void {
            if (empty($model->slug)) {
                $source = $model->slugSource();
                $model->slug = Str::slug((string) ($model->{$source} ?? ''));
            }
        });
    }

    protected function slugSource(): string
    {
        return 'title';
    }
}

