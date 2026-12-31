<?php

function hamming(string $a, string $b): int
{
    $array_salida1 = str_split($a);
    $array_salida2 = str_split($b);
    $contador = 0;

    for ($i = 0; $i < count($array_salida1); $i++) {
        if ($array_salida1[$i] != $array_salida2[$i]) {
            $contador++;
        }
    }

    return $contador;
}
