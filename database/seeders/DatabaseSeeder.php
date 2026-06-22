<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            LearningPathSeeder::class,
            CouponSeeder::class,
            BadgeSeeder::class,
            FaqSeeder::class,
            HomepageSettingSeeder::class,
            SessionSeeder::class,
            PersonalAccessTokenSeeder::class,
            ActivityLogSeeder::class,
            CourseSeeder::class,
            ChapterSeeder::class,
            LessonSeeder::class,
            QuizSeeder::class,
        ]);
    }
}
