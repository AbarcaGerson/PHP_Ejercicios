<?php

function longestConsec(array $array, int $k): string
{
    $array_salida = [];
    $max = -9999;

    for ($i = 0; $i < count($array); $i++) {
        if ($k > 1) {
            if ($i < count($array) - 1) {
                $array_salida[] = implode("", array_slice($array, $i, $k));
                if (strlen($array_salida[$i]) > $max) {
                    $max = strlen($array_salida[$i]);
                }
            }
        } elseif ($k == 1) {
            $array_salida[] = implode("", array_slice($array, $i, $k));
            if (strlen($array_salida[$i]) > $max) {
                $max = strlen($array_salida[$i]);
            }
        }
    }

    foreach ($array_salida as $cadena) {
        if (strlen($cadena) == $max) {
            return $cadena;
        }
    }

    return "";
}
