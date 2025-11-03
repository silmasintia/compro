<?php
namespace App\Helpers;

class HtmlHelper
{
    /**
     * Display HTML content safely
     *
     * @param string $html
     * @return string
     */
    public static function displayHtml($html)
    {
        if (empty($html)) {
            return '-';
        }
        
        // Decode HTML entities
        $decoded = htmlspecialchars_decode($html, ENT_QUOTES);
        
        // Additional cleaning
        $decoded = str_replace('&nbsp;', ' ', $decoded);
        
        return $decoded;
    }
}