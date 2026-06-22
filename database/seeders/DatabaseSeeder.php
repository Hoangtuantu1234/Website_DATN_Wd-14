<?php

namespace Database\Seeders;

<<<<<<< Updated upstream
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
=======
>>>>>>> Stashed changes
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
<<<<<<< Updated upstream
    use WithoutModelEvents;

=======
>>>>>>> Stashed changes
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
<<<<<<< Updated upstream
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
=======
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
>>>>>>> Stashed changes
        ]);
    }
}
