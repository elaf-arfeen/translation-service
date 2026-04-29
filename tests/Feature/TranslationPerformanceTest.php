<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TranslationPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_search_responds_under_200ms(): void
    {
        Translation::factory()->count(1000)->create();

        $start = microtime(true);

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation')
            ->assertStatus(200);

        $ms = (microtime(true) - $start) * 1000;

        $this->assertLessThan(200, $ms, "Search took {$ms}ms, expected < 200ms");
    }

    public function test_search_with_filters_responds_under_200ms(): void
    {
        $tag          = Tag::factory()->create(['name' => 'web']);
        $translations = Translation::factory()->count(1000)->create();
        $translations->each(fn($t) => $t->tags()->attach($tag));

        $start = microtime(true);

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation?tags[]=web&per_page=50')
            ->assertStatus(200);

        $ms = (microtime(true) - $start) * 1000;

        $this->assertLessThan(200, $ms, "Filtered search took {$ms}ms, expected < 200ms");
    }

    public function test_export_responds_under_500ms(): void
    {
        Translation::factory()->count(1000)->create();

        $start = microtime(true);

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200);

        $ms = (microtime(true) - $start) * 1000;

        $this->assertLessThan(500, $ms, "Export took {$ms}ms, expected < 500ms");
    }

    public function test_no_n_plus_one_on_search(): void
    {
        $tag          = Tag::factory()->create(['name' => 'web']);
        $translations = Translation::factory()->count(20)->create();
        $translations->each(fn($t) => $t->tags()->attach($tag));

        $queryCount = 0;
        DB::listen(function () use (&$queryCount) {
            $queryCount++;
        });

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation?tags[]=web')
            ->assertStatus(200);

        // should be: 1 auth + 1 translations + 1 tags eager load = ~3-4 max
        $this->assertLessThanOrEqual(5, $queryCount, "Too many queries: {$queryCount}");
    }

    public function test_memory_usage_on_export_stays_flat(): void
    {
        Translation::factory()->count(1000)->create();

        $memBefore = memory_get_usage(true);

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200);

        $memAfter = memory_get_usage(true);
        $diffMB   = ($memAfter - $memBefore) / 1024 / 1024;

        // should not spike more than 30MB for 1000 records
        $this->assertLessThan(30, $diffMB, "Memory spiked by {$diffMB}MB");
    }
}