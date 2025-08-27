<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Learn various programming languages and frameworks',
                'is_active' => true,
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'Graphic design, UI/UX design, and digital art courses',
                'is_active' => true,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Business development, marketing, and entrepreneurship',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'description' => 'Social media marketing, SEO, and online advertising',
                'is_active' => true,
            ],
            [
                'name' => 'Photography',
                'slug' => 'photography',
                'description' => 'Digital photography and photo editing techniques',
                'is_active' => true,
            ],
            [
                'name' => 'Language',
                'slug' => 'language',
                'description' => 'Foreign language learning courses',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
