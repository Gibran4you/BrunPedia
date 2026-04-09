<?php

/**
 * Format rupiah currency
 *
 * @param float|int|null $value
 * @return string
 */
if (!function_exists('rupiah')) {
    function rupiah($value)
    {
        if ($value === null) {
            return 'Rp 0,-';
        }

        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

/**
 * Alias untuk rupiah
 */
if (!function_exists('currency')) {
    function currency($value)
    {
        return rupiah($value);
    }
}

/**
 * Format harga dengan rupiah dan trailing comma
 */
if (!function_exists('formatPrice')) {
    function formatPrice($value)
    {
        if ($value === null) {
            return 'Rp 0,-';
        }

        return 'Rp ' . number_format($value, 0, ',', '.') . ',-';
    }
}

/**
 * Parse harga dari string
 */
if (!function_exists('parsePrice')) {
    function parsePrice($priceString)
    {
        // Remove "Rp", spaces, dots, and commas
        $cleaned = str_replace(['Rp', ' ', '.', ',', '-'], '', $priceString);
        return (int) $cleaned;
    }
}
