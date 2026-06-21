<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Faq;
use App\Models\HomepageSetting;
use App\Models\LearningPath;
use App\Models\LearningPathCourse;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $instructor = User::create([
            'name' => 'Nguyễn Văn Giảng',
            'email' => 'instructor@example.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'bio' => 'Giảng viên với 10 năm kinh nghiệm lập trình',
            'email_verified_at' => now(),
        ]);

        $student = User::create([
            'name' => 'Trần Thị Học',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        $categories = collect([
            ['name' => 'Lập trình Web', 'slug' => 'lap-trinh-web', 'description' => 'Khóa học về phát triển web'],
            ['name' => 'Thiết kế UI/UX', 'slug' => 'thiet-ke-ui-ux', 'description' => 'Khóa học thiết kế giao diện'],
            ['name' => 'Data Science', 'slug' => 'data-science', 'description' => 'Khoa học dữ liệu và AI'],
            ['name' => 'Marketing', 'slug' => 'marketing', 'description' => 'Digital Marketing'],
        ])->map(fn ($cat) => Category::create($cat));

        $courses = [];
        $courseData = [
            ['title' => 'Laravel từ Zero đến Hero', 'level' => 'beginner', 'price' => 499000, 'sale_price' => 299000],
            ['title' => 'React.js Masterclass', 'level' => 'intermediate', 'price' => 599000, 'sale_price' => null],
            ['title' => 'UI/UX Design Fundamentals', 'level' => 'beginner', 'price' => 399000, 'sale_price' => 199000],
            ['title' => 'Python cho Data Science', 'level' => 'advanced', 'price' => 699000, 'sale_price' => 499000],
        ];

        foreach ($courseData as $i => $data) {
            $course = Course::create([
                ...$data,
                'instructor_id' => $instructor->id,
                'category_id' => $categories[$i % $categories->count()]->id,
                'slug' => \Illuminate\Support\Str::slug($data['title']),
                'description' => 'Mô tả chi tiết khóa học '.$data['title'],
                'objectives' => 'Nắm vững kiến thức và thực hành dự án thực tế',
                'status' => 'published',
                'is_featured' => $i < 2,
                'rating_avg' => 4.5,
                'rating_count' => 10,
                'published_at' => now(),
                'tags' => ['php', 'web', 'programming'],
            ]);

            $chapter = Chapter::create([
                'course_id' => $course->id,
                'title' => 'Chương 1: Giới thiệu',
                'sort_order' => 0,
            ]);

            Lesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Bài 1: Tổng quan khóa học',
                'type' => 'video',
                'video_url' => 'https://example.com/video1.mp4',
                'duration_seconds' => 600,
                'is_preview' => true,
                'sort_order' => 0,
                'content' => 'Nội dung bài giảng giới thiệu về '.$data['title'],
            ]);

            $lesson2 = Lesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Bài 2: Kiến thức nền tảng',
                'type' => 'video',
                'video_url' => 'https://example.com/video2.mp4',
                'duration_seconds' => 1200,
                'sort_order' => 1,
                'content' => 'Nội dung bài giảng nền tảng',
            ]);

            $quiz = Quiz::create([
                'lesson_id' => $lesson2->id,
                'title' => 'Quiz chương 1',
                'pass_score' => 70,
            ]);

            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => 'Đây có phải là câu hỏi mẫu?',
                'type' => 'single',
                'points' => 10,
            ]);

            QuizOption::create(['quiz_question_id' => $question->id, 'option_text' => 'Đúng', 'is_correct' => true]);
            QuizOption::create(['quiz_question_id' => $question->id, 'option_text' => 'Sai', 'is_correct' => false]);

            $courses[] = $course;
        }

        Coupon::create([
            'code' => 'WELCOME20',
            'type' => 'percent',
            'value' => 20,
            'min_order_amount' => 100000,
            'max_uses' => 100,
            'is_active' => true,
            'expires_at' => now()->addMonths(3),
        ]);

        $path = LearningPath::create([
            'title' => 'Lộ trình Fullstack Developer',
            'slug' => 'fullstack-developer',
            'description' => 'Học theo trình tự để trở thành Fullstack Developer',
            'level' => 'intermediate',
        ]);

        foreach ($courses as $i => $course) {
            LearningPathCourse::create([
                'learning_path_id' => $path->id,
                'course_id' => $course->id,
                'sort_order' => $i,
            ]);
        }

        Badge::create(['name' => 'Học viên chăm chỉ', 'slug' => 'diligent-student', 'description' => 'Hoàn thành 5 bài học', 'points_required' => 50]);
        Badge::create(['name' => 'Bậc thầy', 'slug' => 'master', 'description' => 'Hoàn thành 1 khóa học', 'points_required' => 100]);

        Faq::create(['question' => 'Làm sao để đăng ký khóa học?', 'answer' => 'Bạn có thể thêm khóa học vào giỏ hàng và thanh toán qua Momo, VNPay hoặc chuyển khoản.', 'sort_order' => 1]);
        Faq::create(['question' => 'Tôi có thể học thử miễn phí không?', 'answer' => 'Có, mỗi khóa học có các bài preview miễn phí.', 'sort_order' => 2]);
        Faq::create(['question' => 'Làm sao để nhận chứng chỉ?', 'answer' => 'Hoàn thành 100% khóa học để nhận chứng chỉ PDF.', 'sort_order' => 3]);

        HomepageSetting::create([
            'key' => 'banner',
            'value' => ['title' => 'Học mọi lúc, mọi nơi', 'subtitle' => 'Nền tảng học trực tuyến hàng đầu', 'image' => '/images/banner.jpg'],
        ]);

        HomepageSetting::create([
            'key' => 'featured_course_ids',
            'value' => [$courses[0]->id, $courses[1]->id],
        ]);
    }
}
