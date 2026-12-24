<?php

namespace App\Models\Concerns;

trait HasEnglishTranslations
{
    public function translated(string $attribute, mixed $default = null): mixed
    {
        $value = $this->getAttribute($attribute);

        if (app()->getLocale() !== 'en') {
            return $value ?? $default;
        }

        $englishValue = $this->getAttribute($attribute.'_en');

        if (is_string($englishValue)) {
            $englishValue = trim($englishValue) !== '' ? $englishValue : null;
        }

        return $englishValue ?? $value ?? $default;
    }

    public function translatedArray(string $attribute): ?array
    {
        $base = $this->getAttribute($attribute);

        if (app()->getLocale() !== 'en') {
            return is_array($base) ? $base : null;
        }

        $english = $this->getAttribute($attribute.'_en');
        $base = is_array($base) ? $base : [];
        $english = is_array($english) ? $english : [];

        return $this->mergeLocalizedArray($base, $english);
    }

    public function hasEnglishTranslation(string ...$attributes): bool
    {
        foreach ($attributes as $attribute) {
            $value = $this->getAttribute($attribute.'_en');

            if ($value === null || $value === '' || $value === []) {
                return false;
            }
        }

        return true;
    }

    private function mergeLocalizedArray(array $base, array $english): array
    {
        $result = $base;

        foreach ($english as $key => $value) {
            if (is_array($value) && isset($base[$key]) && is_array($base[$key])) {
                $result[$key] = $this->mergeLocalizedArray($base[$key], $value);
            } elseif ($value !== null && $value !== '') {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}
