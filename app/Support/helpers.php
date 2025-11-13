<?php

if (! function_exists('money')) {
    function money(float $value, string $currency = '€'): string
    {
        return number_format($value, 2, ',', '.') . " {$currency}";
    }
}
