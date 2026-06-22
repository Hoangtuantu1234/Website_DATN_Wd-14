<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('homepage_settings')->insert([
            [
                'id' => 1,
                'key' => 'banner',
                'value' => '{"image": "/images/banner.jpg", "title": "Học mọi lúc, mọi nơi", "subtitle": "Nền tảng học trực tuyến hàng đầu"}',
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'key' => 'featured_course_ids',
                'value' => '[1, 2]',
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
