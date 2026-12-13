<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $publishedProjects = Project::published()->count();
        $totalProjects = Project::count();

        $publishedArticles = Article::published()->count();
        $totalArticles = Article::count();

        $publishedOrgs = Organization::published()->count();
        $publishedServices = Service::published()->count();
        $techCount = Technology::count();

        $settings = SiteSetting::current();

        return [
            Stat::make('Published Projects', (string) $publishedProjects)
                ->description("{$totalProjects} total in CMS")
                ->color('primary'),

            Stat::make('Published Articles', (string) $publishedArticles)
                ->description("{$totalArticles} total in CMS")
                ->color('info'),

            Stat::make('Stack & Capabilities', "{$techCount} techs")
                ->description("{$publishedServices} services · {$publishedOrgs} orgs")
                ->color('gray'),

            Stat::make('Portfolio Status', $settings->is_available ? 'Available' : 'Unavailable')
                ->description($settings->availability_text ?: 'Status badge')
                ->color($settings->is_available ? 'success' : 'gray'),
        ];
    }
}

