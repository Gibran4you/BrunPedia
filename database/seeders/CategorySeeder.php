<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiksi',
                'description' => 'Buku cerita dan novel fiksi',
            ],
            [
                'name' => 'Non-Fiksi',
                'description' => 'Buku fakta dan pengetahuan',
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Buku tentang teknologi dan pemrograman',
            ],
            [
                'name' => 'Bisnis',
                'description' => 'Buku tentang bisnis dan kewirausahaan',
            ],
            [
                'name' => 'Self-Help',
                'description' => 'Buku pengembangan diri',
            ],
            [
                'name' => 'Komik',
                'description' => 'Buku komik dan manga',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
