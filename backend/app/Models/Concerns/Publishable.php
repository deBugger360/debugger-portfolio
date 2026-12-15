<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Standardizes published-content filtering across CMS models.
 */
trait Publishable
{
    protected static function bootPublishable(): void
    {
        static::saving(function ($model): void {
            if (
                $model->status === 'published'
                && in_array('published_at', $model->getFillable(), true)
                && empty($model->published_at)
            ) {
                $model->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        $query->where('status', 'published');

        if (in_array('published_at', $this->getFillable(), true)) {
            $query->whereNotNull('published_at')
                ->where('published_at', '<=', now());
        }

        return $query;
    }
}
