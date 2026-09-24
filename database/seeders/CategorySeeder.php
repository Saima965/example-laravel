<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Technology',
            'Business',
            'Education',
            'Health',
            'Arts & Culture',
            'Community',
            'Sports',
            'Workshop',
        ];

        foreach ( $categories as $name ) {
            Category::firstOrCreate(
                [
                    'slug' => Str::slug( $name ),
                ],
                [
                    'name' => $name,
                ]
            );
        }
    }
}
