<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_search_requires_authentication(): void
    {
        $this->getJson('/api/v1/translation/')
            ->assertStatus(401);
    }

    public function test_search_returns_paginated_response(): void
    {
        Translation::factory()->count(20)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/')
            ->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'pagination' => [
                    'per_page',
                    'next_cursor',
                    'prev_cursor',
                    'has_more',
                ],
                'code',
            ]);
    }

    public function test_search_by_key_returns_correct_result(): void
    {
        Translation::factory()->create(['key' => 'auth.login.button']);
        Translation::factory()->count(5)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/?key=auth.login.button')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.key', 'auth.login.button');
    }

    public function test_search_by_tag_returns_correct_result(): void
    {
        $tag         = Tag::factory()->create(['name' => 'web']);
        $translation = Translation::factory()->create();
        $translation->tags()->attach($tag);

        Translation::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/?tags[]=web')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_search_response_has_correct_structure(): void
    {
        Translation::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'key', 'language', 'content', 'tags'],
                ],
            ]);
    }

    public function test_cursor_pagination_next_page(): void
    {
        Translation::factory()->count(30)->create();

        $first = $this->actingAs($this->user)
            ->getJson('/api/v1/translation/?per_page=10')
            ->assertStatus(200);

        $nextCursor = $first->json('pagination.next_cursor');
        $this->assertNotNull($nextCursor);

        $this->actingAs($this->user)
            ->getJson("/api/v1/translation/?per_page=10&cursor={$nextCursor}")
            ->assertStatus(200)
            ->assertJsonCount(10, 'data');
    }

    public function test_per_page_respected(): void
    {
        Translation::factory()->count(50)->create();

        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/?per_page=15')
            ->assertStatus(200)
            ->assertJsonPath('pagination.per_page', 15);
    }

    public function test_returns_empty_data_when_no_match(): void
    {
        $this->actingAs($this->user)
            ->getJson('/api/v1/translation/?key=non.existent')
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }
}