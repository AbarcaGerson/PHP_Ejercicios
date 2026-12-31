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
