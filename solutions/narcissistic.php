<?php

function narcissistic(int $value): bool {
    $digits = str_split(strval($value));
    $sum = 0;

    foreach($digits as $digit){
        $sum = $sum + (pow($digit, count($digits)));
    }

    return ($sum == $value) ? true : false;
}
