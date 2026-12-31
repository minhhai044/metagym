<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        if (Reward::query()->exists()) {
            return;
        }

        $rewards = [
            [
                'name' => 'Lì Xì Đặc Biệt 500.000đ',
                'description' => 'Trừ trực tiếp 500.000đ vào gói tập hoặc nhận tiền mặt tại quầy lễ tân META GYM.',
                'probability' => 3.00,
                'quantity' => 5,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Tặng 1 Tháng Tập Miễn Phí',
                'description' => 'Cộng thêm 30 ngày tập miễn phí vào thẻ hội viên META GYM.',
                'probability' => 7.00,
                'quantity' => 10,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Lì Xì Tiền Mặt 200.000đ',
                'description' => 'Nhận trực tiếp bao lì xì tiền mặt 200.000đ tại quầy lễ tân.',
                'probability' => 10.00,
                'quantity' => 20,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Voucher Giảm 15% Gói Tập',
                'description' => 'Áp dụng khi đăng ký mới hoặc gia hạn gói tập từ 3 tháng trở lên.',
                'probability' => 20.00,
                'quantity' => 50,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Tặng 2 Buổi Tập PT 1-1',
                'description' => 'Trải nghiệm 2 buổi tập cùng Huấn luyện viên cá nhân chuyên nghiệp tại META GYM.',
                'probability' => 25.00,
                'quantity' => 60,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Bình Nước Thể Thao META GYM',
                'description' => 'Bình shaker thể thao cao cấp phiên bản giới hạn của META GYM.',
                'probability' => 20.00,
                'quantity' => 80,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Lì Xì Lộc Xuân 50.000đ',
                'description' => 'Lộc may mắn đầu năm trị giá 50.000đ nhận ngay tại quầy lễ tân.',
                'probability' => 15.00,
                'quantity' => null,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($rewards as $reward) {
            Reward::query()->create($reward);
        }
    }
}
