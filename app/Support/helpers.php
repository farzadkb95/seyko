<?php

use App\Models\Setting;

if (! function_exists('fa_num')) {
    /** 1234 → ۱۲۳۴ */
    function fa_num($value): string
    {
        return strtr((string) $value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }
}

if (! function_exists('fa_to_en')) {
    /** "۱۲٬۵۰۰" → "12500" — lets admins and customers type Persian digits */
    function fa_to_en(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $map = ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            ',' => '', '٬' => '', '،' => ''];

        return trim(strtr($value, $map));
    }
}

if (! function_exists('toman')) {
    function toman($amount): string
    {
        return fa_num(number_format((int) $amount)).' تومان';
    }
}

if (! function_exists('jdate')) {
    /** Jalali date via PHP intl (no extra package). */
    function jdate($date, string $pattern = 'yyyy/MM/dd'): string
    {
        if (! $date) {
            return '—';
        }
        if (class_exists(IntlDateFormatter::class)) {
            $fmt = new IntlDateFormatter('fa_IR@calendar=persian', IntlDateFormatter::NONE, IntlDateFormatter::NONE,
                'Asia/Tehran', IntlDateFormatter::TRADITIONAL, $pattern);
            $out = $fmt->format($date);
            if ($out !== false) {
                return $out;
            }
        }

        return $date->format('Y-m-d');
    }
}

if (! function_exists('fa_slug')) {
    /** Str::slug() deletes Persian letters — this keeps them: "دفتر فانتزی" → "دفتر-فانتزی" */
    function fa_slug(string $text): string
    {
        $slug = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower(trim($text))), '-');

        return $slug !== '' ? $slug : \Illuminate\Support\Str::random(8);
    }
}

if (! function_exists('unique_slug')) {
    function unique_slug(string $model, string $text, ?int $ignoreId = null): string
    {
        $base = fa_slug($text);
        $slug = $base;
        $i = 2;
        while ($model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}
