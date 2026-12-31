<?php

function digPow($n, $p) {
    $arrayNumber = str_split($n);
    $sum = array_sum(array_map(function($value) use (&$p){
        return $value ** $p++;
    }, $arrayNumber));

    return $sum % $n == 0 ? $sum / $n : -1;
}

return [
    'title' => 'Playing with digits',
    'topic' => 'Números',
    'summary' => 'Eleva cada dígito a potencias seguidas y revisa si la suma es múltiplo del número.',
    'kyu' => 6,
    'kata' => '5552101f47fc5178b1000050',
    'examples' => [
        [[695, 2], 2],
        [[89, 1], 1],
        [[92, 1], -1],
        [[46288, 3], 51],
    ],
];
