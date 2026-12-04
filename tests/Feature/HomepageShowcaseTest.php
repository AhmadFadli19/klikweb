<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageShowcaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplied_projects_appear_without_seeding_or_database_writes(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Beskabean')->assertSee('Alfian Mahendra')->assertSee('Foundly UPNVJ')
            ->assertSee('projectShowcase')->assertSee('project-preview-title')
            ->assertDontSee('/portfolio/beskabean-cafe-roastery', false);

        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_existing_projects_keep_their_details_and_other_portfolios(): void
    {
        $project = Portfolio::create(['title' => 'Beskabean milik admin', 'slug' => 'beska-lama', 'url' => 'https://contohbeska.vercel.app', 'is_featured' => false]);
        Portfolio::create(['title' => 'Karya lain', 'slug' => 'karya-lain', 'is_featured' => true]);

        $this->get('/')->assertOk()->assertSee('Beskabean milik admin')->assertSee('/portfolio/beska-lama', false);
        $this->get('/portfolios')->assertOk()->assertSee('Karya lain');
        $this->assertDatabaseCount('portfolios', 2);
        $this->assertFalse($project->fresh()->is_featured);
    }
}
