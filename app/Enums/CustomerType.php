<?php

namespace App\Enums;

enum CustomerType: string
{
    case New = 'new';
    case Renewal = 'renewal';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Khách hàng mới',
            self::Renewal => 'Khách hàng gia hạn thẻ',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::New->value => self::New->label(),
            self::Renewal->value => self::Renewal->label(),
        ];
    }
}
