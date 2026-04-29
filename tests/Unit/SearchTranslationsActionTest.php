<?php

namespace Tests\Unit;

use App\Actions\Translation\SearchTranslationsAction;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTranslationsActionTest extends TestCase
{
    use RefreshDatabase;

    private SearchTranslationsAction $action;

    protected function setUp(): void
    {
        parent::setUp();
        $this->action = new SearchTranslationsAction();
    }

    public function test_returns_all_translations_when_no_filters(): void
    {
        Translation::factory()->count(10)->create();

        $result = $this->action->execute([]);

        $this->assertCount(10, $result->items());
    }

    public function test_filters_by_exact_key(): void
    {
        $translation = Translation::factory()->create(['key' => 'key_dd4552fb-ab2f-3822-b1d8-8256389c52bd']);
        Translation::factory()->count(5)->create();

        $result = $this->action->execute(['key' => 'key_dd4552fb-ab2f-3822-b1d8-8256389c52bd']);

        $this->assertCount(1, $result->items());
        $this->assertEquals('key_dd4552fb-ab2f-3822-b1d8-8256389c52bd', $result->items()[0]->key);
    }

    public function test_filters_by_content_fulltext(): void
    {
        Translation::factory()->create(['content' => 'Facere nesciunt ut.']);
        Translation::factory()->create(['content' => 'Enim consequatur ullam non.']);

        $result = $this->action->execute(['content' => 'Libero quasi a.']);

        $this->assertCount(1, $result->items());
    }

    public function test_filters_by_tags(): void
    {
        $tag = Tag::factory()->create(['name' => 'web']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        Translation::factory()->count(3)->create(); // no tags

        $result = $this->action->execute(['tags' => ['web']]);

        $this->assertCount(1, $result->items());
    }

    public function test_filters_by_multiple_tags(): void
    {
        $webTag    = Tag::factory()->create(['name' => 'web']);
        $mobileTag = Tag::factory()->create(['name' => 'mobile']);

        $translation = Translation::factory()->create();
        $translation->tags()->attach([$webTag->id, $mobileTag->id]);

        Translation::factory()->count(2)->create();

        $result = $this->action->execute(['tags' => ['web', 'mobile']]);

        $this->assertCount(1, $result->items());
    }

    public function test_returns_empty_when_key_not_found(): void
    {
        Translation::factory()->count(5)->create();

        $result = $this->action->execute(['key' => 'non.existent.key']);

        $this->assertCount(0, $result->items());
    }

    public function test_tags_eager_loaded(): void
    {
        $tag         = Tag::factory()->create(['name' => 'web']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        $result = $this->action->execute([]);

        $this->assertTrue($result->items()[0]->relationLoaded('tags'));
    }

    public function test_per_page_is_clamped_to_max_100(): void
    {
        Translation::factory()->count(10)->create();

        $result = $this->action->execute([], 9999);

        $this->assertEquals(100, $result->perPage());
    }

    public function test_per_page_is_clamped_to_min_10(): void
    {
        Translation::factory()->count(20)->create();

        $result = $this->action->execute([], 1);

        $this->assertEquals(10, $result->perPage());
    }

    public function test_tags_as_comma_string_parsed_correctly(): void
    {
        $tag         = Tag::factory()->create(['name' => 'web']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        $result = $this->action->execute(['tags' => 'web,mobile']);

        $this->assertCount(1, $result->items());
    }
}