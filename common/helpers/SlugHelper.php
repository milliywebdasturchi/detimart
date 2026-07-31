<?php

declare(strict_types=1);

namespace common\helpers;

/**
 * Transliterates Uzbek/Russian Cyrillic (and Uzbek Latin diacritics) into a URL-safe slug.
 */
final class SlugHelper
{
    private const MAP = [
        'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ю' => 'yu', 'я' => 'ya',
        'ё' => 'yo', 'э' => 'e', 'ж' => 'zh', 'х' => 'x', 'қ' => 'q', 'ғ' => 'gʻ',
        'ў' => 'oʻ', 'ҳ' => 'h', 'й' => 'y', 'ъ' => '', 'ь' => '',
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e',
        'з' => 'z', 'и' => 'i', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f',
        'ʻ' => '', 'ʼ' => '', '’' => '', '\'' => '',
    ];

    public static function generate(string $value): string
    {
        $value = mb_strtolower($value, 'UTF-8');
        $value = strtr($value, self::MAP);
        $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';

        return trim($value, '-');
    }
}
