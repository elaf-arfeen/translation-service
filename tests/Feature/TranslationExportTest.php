<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationExportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_export_requires_authentication(): void
    {
        $this->getJson('/api/v1/translation/export')
            ->assertStatus(401);
    }

    public function test_export_returns_success_response(): void
    {
        Translation::factory()->count(5)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'code',
            ])
            ->assertJsonPath('success', true);
    }

    public function test_export_has_no_pagination(): void
    {
        Translation::factory()->count(5)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200)
            ->assertJsonPath('pagination', null);
    }

    public function test_export_returns_all_records(): void
    {
        Translation::factory()->count(25)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200)
            ->assertJsonCount(25, 'data');
    }

    public function test_export_data_has_correct_structure(): void
    {
        Translation::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['key', 'language', 'content', 'tags'],
                ],
            ]);
    }

    public function test_export_filters_by_key(): void
    {
        Translation::factory()->create(['key' => 'auth.login']);
        Translation::factory()->count(4)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export?key=auth.login')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.key', 'auth.login');
    }

    public function test_export_filters_by_tags(): void
    {
        $tag         = Tag::factory()->create(['name' => 'mobile']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        Translation::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/export?tags[]=mobile')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

   
}