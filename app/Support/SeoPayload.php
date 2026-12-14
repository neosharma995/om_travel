<?php

namespace App\Support;

use App\Models\PageSeo;
use Illuminate\Validation\Rule;

class SeoPayload
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public static function rules(): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', Rule::in(array_keys(PageSeo::ROBOTS_OPTIONS))],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, ?string>
     */
    public static function extract(array $validated): array
    {
        return [
            'meta_title' => self::nullableTrimmed($validated['meta_title'] ?? null),
            'meta_description' => self::nullableTrimmed($validated['meta_description'] ?? null),
            'meta_keywords' => self::nullableTrimmed($validated['meta_keywords'] ?? null),
            'og_image' => self::nullableTrimmed($validated['og_image'] ?? null),
            'robots' => self::nullableTrimmed($validated['robots'] ?? null) ?? 'index, follow',
        ];
    }

    private static function nullableTrimmed(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
