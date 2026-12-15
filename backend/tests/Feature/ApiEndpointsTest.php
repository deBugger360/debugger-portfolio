<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoints_return_only_published_projects_with_technologies(): void
    {
        $laravel = Technology::create([
            'name' => 'Laravel',
            'category' => 'Backend Engineering',
            'sort_order' => 1,
        ]);

        $featured = Project::create([
            'title' => 'Featured System',
            'slug' => 'featured-system',
            'cover_image' => 'projects/featured.png',
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
            'published_at' => now()->subDay(),
        ]);
        $featured->technologies()->attach($laravel);

        Project::create([
            'title' => 'Regular System',
            'slug' => 'regular-system',
            'status' => 'published',
            'is_featured' => false,
            'sort_order' => 2,
            'published_at' => now()->subDay(),
        ]);

        Project::create([
            'title' => 'Draft System',
            'slug' => 'draft-system',
            'status' => 'draft',
            'is_featured' => true,
            'published_at' => now()->subDay(),
        ]);

        Project::create([
            'title' => 'Scheduled System',
            'slug' => 'scheduled-system',
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->getJson('/api/v1/projects')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'featured-system')
            ->assertJsonPath('data.0.technologies.0.slug', 'laravel')
            ->assertJsonPath('data.1.slug', 'regular-system');

        $this->getJson('/api/v1/projects/featured')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'featured-system');

        $this->getJson('/api/v1/projects/featured-system')
            ->assertOk()
            ->assertJsonPath('data.slug', 'featured-system')
            ->assertJsonMissingPath('data.status');

        $this->getJson('/api/v1/projects/draft-system')->assertNotFound();
        $this->getJson('/api/v1/projects/scheduled-system')->assertNotFound();
    }

    public function test_technologies_organizations_services_and_testimonials_endpoints(): void
    {
        Technology::create(['name' => 'Docker', 'category' => 'Infrastructure & Tools', 'sort_order' => 1]);

        Organization::create(['name' => 'Debug Lab', 'is_reversed_logo' => true, 'status' => 'published', 'sort_order' => 1]);
        Organization::create(['name' => 'Hidden Org', 'status' => 'draft', 'sort_order' => 2]);

        Service::create(['title' => 'Systems Engineering', 'status' => 'published', 'sort_order' => 1]);
        Service::create(['title' => 'Draft Service', 'status' => 'draft', 'sort_order' => 2]);

        Testimonial::create(['author_name' => 'Alice', 'content' => 'Solid work', 'status' => 'published', 'sort_order' => 1]);
        Testimonial::create(['author_name' => 'Bob', 'content' => 'Hidden', 'status' => 'draft', 'sort_order' => 2]);

        $this->getJson('/api/v1/technologies')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'Infrastructure & Tools');

        $this->getJson('/api/v1/organizations')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.is_reversed_logo', true);

        $this->getJson('/api/v1/services')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'systems-engineering');

        $this->getJson('/api/v1/testimonials')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.author_name', 'Alice');
    }

    public function test_articles_endpoints_filter_unpublished_and_scheduled(): void
    {
        Article::create([
            'title' => 'Published Article',
            'slug' => 'published-article',
            'is_featured' => true,
            'reaction_count' => 3,
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        Article::create([
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'status' => 'draft',
            'published_at' => now()->subHour(),
        ]);

        $this->getJson('/api/v1/articles')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'published-article')
            ->assertJsonPath('data.0.reaction_count', 3);

        $this->getJson('/api/v1/articles/published-article')
            ->assertOk()
            ->assertJsonPath('data.slug', 'published-article');

        $this->getJson('/api/v1/articles/draft-article')->assertNotFound();
    }

    public function test_site_settings_endpoint_returns_structured_payload(): void
    {
        SiteSetting::current()->update([
            'hero_headline' => 'Scalable Digital Systems',
            'is_available' => true,
            'social_links' => [
                ['platform' => 'GitHub', 'url' => 'https://github.com/deBugger360'],
            ],
        ]);

        $this->getJson('/api/v1/site-settings')
            ->assertOk()
            ->assertJsonPath('data.hero.headline', 'Scalable Digital Systems')
            ->assertJsonPath('data.availability.is_available', true)
            ->assertJsonPath('data.social_links.0.platform', 'GitHub');
    }
}

