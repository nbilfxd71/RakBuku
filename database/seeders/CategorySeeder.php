<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Buku cerita dan novel'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku pengetahuan dan referensi'],
            ['name' => 'Teknologi', 'description' => 'Buku tentang teknologi dan informatika'],
            ['name' => 'Bisnis', 'description' => 'Buku tentang bisnis dan entrepreneurship'],
            ['name' => 'Seni & Budaya', 'description' => 'Buku tentang seni, musik, dan budaya'],
            ['name' => 'Pendidikan', 'description' => 'Buku untuk keperluan pendidikan'],
            ['name' => 'Kesehatan', 'description' => 'Buku tentang kesehatan dan wellness'],
            ['name' => 'Sejarah', 'description' => 'Buku tentang sejarah dan peradaban'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
