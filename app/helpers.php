<?php

if (! function_exists('highlight')) {
    function highlight($text, $keyword)
    {
        if (!$keyword) return e($text);

        return preg_replace(
            "/(" . preg_quote($keyword, '/') . ")/i",
            '<span class="bg-yellow-200 font-semibold">$1</span>',
            e($text)
        );
    }
}
