<?php

namespace App\Helpers;

class NumberHelper
{
    public static function removeTrailingZeros($num): mixed
    {
        $pos = strpos($num, '.');
        if ($pos === false) { // it is integer number
            return $num;
        } else { // it is decimal number
            return rtrim(rtrim($num, '0'), '.');
        }
    }
}
