<?php

namespace App\Support;

/**
 * Hiển thị giá theo ngôn ngữ (chuyển từ localize.ts của bản React).
 * Giá gốc luôn là VND; USD/JPY chỉ là giá THAM KHẢO để hiển thị, đơn hàng vẫn tính bằng VND.
 */
class Money
{
    public const VND_PER_USD = 27000;
    public const VND_PER_JPY = 179;

    public static function format($vnd, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $vnd = (float) $vnd;

        return match ($locale) {
            'en'    => '$' . number_format(round($vnd / self::VND_PER_USD, 2), 2, '.', ','),
            'ja'    => '¥' . number_format(round($vnd / self::VND_PER_JPY), 0, '.', ','),
            default => number_format($vnd, 0, ',', '.') . 'đ',
        };
    }
}
