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

return [
    'title' => 'Consecutive strings',
    'topic' => 'Textos',
    'summary' => 'Une k textos seguidos y devuelve la primera unión más larga.',
    'kyu' => 6,
    'kata' => '56a5d994ac971f1ac500003e',
    'examples' => [
        [[['zone', 'abigail', 'theta'], 2], 'abigailtheta'],
        [[['tree', 'foling', 'trashy', 'blue'], 2], 'folingtrashy'],
        [[['ejjjjmmtthh', 'zxxuueeg', 'aanlljrrrxx', 'dqqqaaabbb', 'oocccffuucccjjjkkkjyyyeehh'], 1], 'oocccffuucccjjjkkkjyyyeehh'],
    ],
];
