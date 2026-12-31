<?php

function multiplesOf3Or5(int $number): int
{
    $array_resultado = [];
    $numbers = range(1, $number - 1);

    $multiples = array_filter($numbers, function ($value) use ($array_resultado) {
        if ($value % 3 == 0 || $value % 5 == 0) {
            array_push($array_resultado, $value);
        }

        return $array_resultado;
    });

    return array_sum($multiples);
}

return [
    'title' => 'Multiples of 3 or 5',
    'topic' => 'Números',
    'summary' => 'Suma los múltiplos de 3 o 5 menores que un número.',
    'kyu' => 6,
    'kata' => '514b92a657cdc65150000006',
    'examples' => [
        [[10], 23],
        [[20], 78],
    ],
];
