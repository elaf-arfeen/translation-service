<?php

namespace Tests\Unit;

use App\Actions\Translation\ExportTranslationsAction;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportTranslationsActionTest extends TestCase
{
    use RefreshDatabase;

    private ExportTranslationsAction $action;

    protected function setUp(): void
    {
        parent::setUp();
        $this->action = new ExportTranslationsAction();
    }

    public function test_returns_all_translations(): void
    {
        Translation::factory()->count(10)->create();

        $result = $this->action->execute([]);

        $this->assertCount(10, $result);
    }

    public function test_export_includes_language_code(): void
    {
        Translation::factory()->create();

        $result = $this->action->execute([]);

        $this->assertNotNull($result->first()->language);
    }

    public function test_export_filters_by_key(): void
    {
        Translation::factory()->create(['key' => 'key_d80957d3-2795-3083-807a-50b86680c77d']);
        Translation::factory()->count(4)->create();

        $result = $this->action->execute(['key' => 'key_d80957d3-2795-3083-807a-50b86680c77d']);

        $this->assertCount(1, $result);
        $this->assertEquals('key_d80957d3-2795-3083-807a-50b86680c77d', $result->first()->key);
    }

    public function test_export_filters_by_tags(): void
    {
        $tag         = Tag::factory()->create(['name' => 'mobile']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        Translation::factory()->count(3)->create();

        $result = $this->action->execute(['tags' => ['mobile']]);

        $this->assertCount(1, $result);
    }

    public function test_tags_are_eager_loaded(): void
    {
        $tag         = Tag::factory()->create();
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        $result = $this->action->execute([]);

        $this->assertTrue($result->first()->relationLoaded('tags'));
    }

    public function test_returns_empty_collection_when_no_match(): void
    {
        Translation::factory()->count(5)->create();

        $result = $this->action->execute(['key' => 'does.not.exist']);

        $this->assertCount(0, $result);
    }
}