<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tagIds = Tag::pluck('id')->toArray();

        collect(range(1, 100))->each(function () use ($tagIds) {
            $translations = Translation::factory()
                ->count(1000)
                ->create();

            $pivotData = [];

            foreach ($translations as $translation) {
                $selectedTags = fake()->randomElements($tagIds, rand(1, 3));

                foreach ($selectedTags as $tagId) {
                    $pivotData[] = [
                        'translation_id' => $translation->id,
                        'tag_id' => $tagId,
                    ];
                }
            }

            DB::table('translation_tag')->insert($pivotData);
        });
    }
}
