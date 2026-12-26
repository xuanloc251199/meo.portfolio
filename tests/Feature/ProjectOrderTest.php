<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_are_listed_newest_first_with_undated_ones_last(): void
    {
        foreach (['Undated' => null, 'Oldest' => '2022-01-01', 'Newest' => '2026-01-01', 'Middle' => '2024-01-01'] as $title => $date) {
            Project::create(['title' => $title, 'image' => "works/$title.jpg", 'size' => '1x1', 'type' => 'design', 'completed_at' => $date]);
        }

        $folder = $this->get('/')->assertOk()->viewData('folders')['design'];

        $this->assertSame(['Newest', 'Middle', 'Oldest', 'Undated'], $folder->pluck('title')->all());
    }
}
