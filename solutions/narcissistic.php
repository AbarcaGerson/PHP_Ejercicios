<?php

function narcissistic(int $value): bool {
    $digits = str_split(strval($value));
    $sum = 0;

    foreach($digits as $digit){
        $sum = $sum + (pow($digit, count($digits)));
    }

    return ($sum == $value) ? true : false;
}

return [
    'title' => 'Does my number look big in this?',
    'topic' => 'Números',
    'summary' => 'Dice si un número es igual a la suma de sus dígitos elevados a la cantidad de dígitos.',
    'kyu' => 6,
    'kata' => '5287e858c6b5a9678200083c',
    'examples' => [
        [[153], true],
        [[1652], false],
    ],
];
