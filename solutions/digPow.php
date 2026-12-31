<?php

function digPow($n, $p) {
    $arrayNumber = str_split($n);
    $sum = array_sum(array_map(function($value) use (&$p){
        return $value ** $p++;
    }, $arrayNumber));

    return $sum % $n == 0 ? $sum / $n : -1;
}
