<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (HomepageSection::defaults() as $key => $data) {
            HomepageSection::firstOrCreate(
                ['section_key' => $key],
                [
                    'title' => $data['title'] ?? null,
                    'subtitle' => $data['subtitle'] ?? null,
                    'content' => $data['content'] ?? null,
                    'settings' => $data['settings'] ?? [],
                    'is_enabled' => $data['is_enabled'] ?? true,
                    'sort_order' => $data['sort_order'] ?? 0,
                ]
            );
        }
    }
}
