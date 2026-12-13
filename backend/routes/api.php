<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\OrganizationController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SiteSettingController;
use App\Http\Controllers\Api\V1\TechnologyController;
use App\Http\Controllers\Api\V1\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/featured', [ProjectController::class, 'featured']);
    Route::get('/projects/{slug}', [ProjectController::class, 'show'])
        ->where('slug', '[a-z0-9-]+');

    Route::get('/technologies', [TechnologyController::class, 'index']);
    Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/testimonials', [TestimonialController::class, 'index']);

    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/{slug}', [ArticleController::class, 'show'])
        ->where('slug', '[a-z0-9-]+');

    Route::get('/site-settings', SiteSettingController::class);
});

