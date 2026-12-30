<?php
/**
 * OPAC Accessibility Toolbar — Self-Contained Multi-Language Helper
 */

if (!function_exists('a11y_locale')) {
    function a11y_locale(): string
    {
        global $sysconf;
        $raw = $_GET['select_lang']
            ?? $_COOKIE['select_lang']
            ?? ($sysconf['default_lang'] ?? 'en_US');

        return preg_replace('/[^a-zA-Z0-9_]/', '', (string) $raw) ?: 'en_US';
    }
}

if (!function_exists('a11yt')) {
    function a11yt(string $text): string
    {
        static $dict = null;
        static $loadedLocale = null;

        $locale = a11y_locale();

        if ($dict === null || $loadedLocale !== $locale) {
            $loadedLocale = $locale;
            $langFile = __DIR__ . '/lang/' . $locale . '.php';
            $dict = is_file($langFile) ? (require $langFile) : [];
            if (!is_array($dict)) {
                $dict = [];
            }
        }

        if (isset($dict[$text]) && $dict[$text] !== '') {
            return $dict[$text];
        }

        return function_exists('__') ? __($text) : $text;
    }
}
