<?php

namespace App\Support;

class Money
{
    /** Aceita "1250", "1250,90", "1.250,90", "1250.90" e "R$ 1.250,90". */
    public const PATTERN = '/^\s*(R\$\s*)?((\d{1,3}(\.\d{3}){1,2}|\d{1,9})(,\d{1,2})?|\d{1,9}\.\d{1,2})\s*$/';

    /** Converte um valor em reais que atende a PATTERN para centavos. */
    public static function toCents(?string $value): ?int
    {
        if ($value === null || ! preg_match(self::PATTERN, $value)) {
            return null;
        }

        $value = (string) preg_replace('/[^\d.,]/', '', $value);

        if (! preg_match('/^\d+\.\d{1,2}$/', $value)) {
            $value = str_replace(['.', ','], ['', '.'], $value);
        }

        return (int) round((float) $value * 100);
    }
}
