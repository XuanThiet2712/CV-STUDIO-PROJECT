<?php

namespace App\Support;

class PresetFingerprint
{
    // True nếu thiết kế dùng lại từ hai dòng chữ trở lên của các mẫu khởi đầu có sẵn
    public static function matches(array $doc): bool
    {
        static $known = null;
        $known ??= array_flip(json_decode((string) @file_get_contents(resource_path('data/preset-texts.json')), true) ?: []);

        $hits = 0;

        foreach ($doc['elements'] ?? [] as $element) {
            if (($element['type'] ?? '') !== 'text') {
                continue;
            }

            $text = mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) ($element['text'] ?? ''))));

            if (mb_strlen($text) >= 8 && isset($known[$text])) {
                $hits++;
            }
        }

        return $hits >= 2;
    }
}
