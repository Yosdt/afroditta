<?php

if (!function_exists('formatCOP')) {
    /**
     * Formatea un número como Pesos Colombianos
     */
    function formatCOP($amount): string
    {
        return '$' . number_format($amount, 0, ',', '.');
    }
}
