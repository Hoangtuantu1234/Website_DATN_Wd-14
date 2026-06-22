<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'id' => 1,
                'name' => 'Lập trình Web',
                'slug' => 'lap-trinh-web',
                'description' => 'Khóa học về phát triển web',
                'icon' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'name' => 'Thiết kế UI/UX',
                'slug' => 'thiet-ke-ui-ux',
                'description' => 'Khóa học thiết kế giao diện',
                'icon' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Khoa học dữ liệu và AI',
                'icon' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 4,
                'name' => 'Marketing',
                'slug' => 'marketing',
                'description' => 'Digital Marketing',
                'icon' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
