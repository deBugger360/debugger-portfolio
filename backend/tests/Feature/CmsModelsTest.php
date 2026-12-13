<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_and_technology_relationship_and_published_scope(): void
    {
        $laravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $astro = Technology::create(['name' => 'Astro', 'slug' => 'astro']);

        $published = Project::create([
            'title' => 'Published Project',
            'slug' => 'published-project',
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
            'published_at' => now()->subDay(),
        ]);
        $published->technologies()->attach([$laravel->id, $astro->id]);

        Project::create([
            'title' => 'Draft Project',
            'slug' => 'draft-project',
            'status' => 'draft',
            'published_at' => now()->subDay(),
        ]);

        Project::create([
            'title' => 'Scheduled Project',
            'slug' => 'scheduled-project',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);

        $this->assertCount(2, $published->technologies);
        $this->assertCount(1, $laravel->projects);
        $this->assertSame(['published-project'], Project::published()->pluck('slug')->all());
    }

    public function test_technology_slug_must_be_unique(): void
    {
        Technology::create(['name' => 'PHP', 'slug' => 'php']);

        $this->expectException(QueryException::class);

        Technology::create(['name' => 'PHP 8', 'slug' => 'php']);
    }

    public function test_organization_casts_and_published_scope(): void
    {
        $org = Organization::create([
            'name' => 'Debug Lab Digital',
            'slug' => 'debug-lab',
            'is_reversed_logo' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Organization::create([
            'name' => 'Draft Org',
            'slug' => 'draft-org',
            'status' => 'draft',
            'sort_order' => 2,
        ]);

        $this->assertTrue($org->is_reversed_logo);
        $this->assertSame(['debug-lab'], Organization::published()->pluck('slug')->all());
    }

    public function test_service_published_scope(): void
    {
        Service::create([
            'title' => 'Systems Engineering',
            'slug' => 'systems-engineering',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Service::create([
            'title' => 'Draft Service',
            'slug' => 'draft-service',
            'status' => 'draft',
            'sort_order' => 2,
        ]);

        $this->assertSame(['systems-engineering'], Service::published()->pluck('slug')->all());
    }

    public function test_testimonial_published_scope(): void
    {
        Testimonial::create([
            'author_name' => 'Jane Doe',
            'content' => 'Great engineering work.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Testimonial::create([
            'author_name' => 'Hidden Person',
            'content' => 'Draft testimonial.',
            'status' => 'draft',
            'sort_order' => 2,
        ]);

        $this->assertSame(['Jane Doe'], Testimonial::published()->pluck('author_name')->all());
    }

    public function test_article_casts_and_published_scope(): void
    {
        $article = Article::create([
            'title' => 'Headless CMS Journey',
            'slug' => 'headless-cms-journey',
            'is_featured' => true,
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        Article::create([
            'title' => 'Future Article',
            'slug' => 'future-article',
            'status' => 'published',
            'published_at' => now()->addHour(),
        ]);

        $this->assertTrue($article->is_featured);
        $this->assertSame(['headless-cms-journey'], Article::published()->pluck('slug')->all());
    }

    public function test_site_setting_singleton_and_casts(): void
    {
        $first = SiteSetting::current();
        $first->update([
            'is_available' => false,
            'social_links' => [
                ['platform' => 'GitHub', 'url' => 'https://github.com/deBugger360'],
            ],
        ]);

        $second = SiteSetting::current();

        $this->assertSame($first->id, $second->id);
        $this->assertFalse($second->is_available);
        $this->assertSame('GitHub', $second->social_links[0]['platform']);
    }

    public function test_admin_panel_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_has_slug_and_ordered_concerns_and_media_url_accessor(): void
    {
        $second = Service::create([
            'title' => 'Second Service',
            'status' => 'published',
            'sort_order' => 20,
        ]);

        $first = Service::create([
            'title' => 'First Service',
            'status' => 'published',
            'sort_order' => 10,
        ]);

        $this->assertSame('second-service', $second->slug);
        $this->assertSame(['first-service', 'second-service'], Service::published()->ordered()->pluck('slug')->all());

        $project = Project::create([
            'title' => 'Media Test',
            'cover_image' => 'projects/example.png',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->assertStringEndsWith('/storage/projects/example.png', $project->cover_image_url);
        $this->assertNull((new Project())->cover_image_url);
    }

    public function test_technology_category_and_sort_order(): void
    {
        $tech = Technology::create([
            'name' => 'Docker',
            'category' => 'Infrastructure & Tools',
            'sort_order' => 5,
        ]);

        $this->assertSame('docker', $tech->slug);
        $this->assertSame('Infrastructure & Tools', $tech->category);
        $this->assertSame(5, $tech->sort_order);
    }
}

