<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('faqs')->insert([
            [
                'id' => 1,
                'question' => 'Làm sao để đăng ký khóa học?',
                'answer' => 'Bạn có thể thêm khóa học vào giỏ hàng và thanh toán qua Momo, VNPay hoặc chuyển khoản.',
                'category' => NULL,
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'question' => 'Tôi có thể học thử miễn phí không?',
                'answer' => 'Có, mỗi khóa học có các bài preview miễn phí.',
                'category' => NULL,
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'question' => 'Làm sao để nhận chứng chỉ?',
                'answer' => 'Hoàn thành 100% khóa học để nhận chứng chỉ PDF.',
                'category' => NULL,
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
