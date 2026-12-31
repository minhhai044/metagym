<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class VietnamesePhoneRule implements ValidationRule
{
    public static function normalize(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return (string) preg_replace('/[\s.\-()]+/', '', trim($value));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $phone = self::normalize(is_scalar($value) ? (string) $value : null);

        if ($phone === '') {
            $fail('Vui lòng nhập số điện thoại.');

            return;
        }

        if (! ctype_digit($phone)) {
            $fail('Số điện thoại chỉ được chứa các chữ số từ 0 đến 9.');

            return;
        }

        if (! str_starts_with($phone, '0')) {
            $fail('Số điện thoại phải bắt đầu bằng số 0.');

            return;
        }

        if (strlen($phone) !== 10) {
            $fail('Số điện thoại phải gồm đúng 10 chữ số.');

            return;
        }

        $adminPhone = (string) config('lucky_draw.admin_phone', '');
        if ($adminPhone !== '' && $phone === $adminPhone) {
            return;
        }

        if (! preg_match('/^0(3[2-9]|5[25689]|7[06-9]|8[1-9]|9[0-9])\d{7}$/', $phone)) {
            $fail('Đầu số điện thoại Việt Nam không hợp lệ (VD: 03x, 05x, 07x, 08x, 09x).');
        }
    }
}
