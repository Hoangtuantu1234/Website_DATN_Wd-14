<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'email_verified_at' => '2026-06-21 13:31:54',
                'password' => '$2y$12$eldoHL8Fn9zOk6wpm7oZrOOYBKNSeDdBJtTCdR0i/nf94zbR8u9Ru',
                'role' => 'admin',
                'avatar' => NULL,
                'bio' => NULL,
                'phone' => NULL,
                'google_id' => NULL,
                'facebook_id' => NULL,
                'two_factor_enabled' => 0,
                'two_factor_secret' => NULL,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'name' => 'Nguyễn Văn Giảng',
                'email' => 'instructor@example.com',
                'email_verified_at' => '2026-06-21 13:31:54',
                'password' => '$2y$12$qEnwRo8GNeu1Pm3XL3r02eiTpfbUZrMrIzGzZIg0qGs6v6OGFqZVy',
                'role' => 'instructor',
                'avatar' => NULL,
                'bio' => 'Giảng viên với 10 năm kinh nghiệm lập trình',
                'phone' => NULL,
                'google_id' => NULL,
                'facebook_id' => NULL,
                'two_factor_enabled' => 0,
                'two_factor_secret' => NULL,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'name' => 'Trần Thị Học',
                'email' => 'student@example.com',
                'email_verified_at' => '2026-06-21 13:31:54',
                'password' => '$2y$12$4vE9Nt/LmPLgO6kjX9IFDeKD7lXpAoBPPEt0AP.haJepOQzQTBKKq',
                'role' => 'student',
                'avatar' => NULL,
                'bio' => NULL,
                'phone' => NULL,
                'google_id' => NULL,
                'facebook_id' => NULL,
                'two_factor_enabled' => 0,
                'two_factor_secret' => NULL,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
