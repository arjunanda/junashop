<?php

namespace Database\Seeders;

use App\Models\Categories;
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
            'Game',
            'Streaming',
            'Sosmed',
            'Pulsa',
            'Pulsa Data / Kuota',
            'PLN'
        ];

        foreach ($categories as $cat) {
            Categories::updateOrCreate(
                ['slug' => Str::slug($cat)],
                [
                    'name' => $cat,
                    'description' => 'Kategori layanan ' . $cat
                ]
            );
        }
    }
}
