<?php

if (!function_exists('bbcodeTg')) {
    function bbCodeTg($string)
    {
        return preg_replace_callback('/\*(.*?)\*/', function ($matches) {
            return '<span class="highlight">' . $matches[1] . '</span>';
        }, $string);
    }
}

if (!function_exists('fixContentUrls')) {
    function fixContentUrls($string)
    {
        // 1. Replace old testing domain URLs
        $string = str_replace(
            ['https://oleka.ucanbedigital.com', 'http://oleka.ucanbedigital.com'],
            '',
            $string
        );

        // 2. Normalize relative image/link paths inside src or href (e.g. src="../../../images/" -> src="/images/")
        $string = preg_replace('/(src|href)=["\'](?:\.\.\/)+/', '$1="/', $string);

        return $string;
    }
}
