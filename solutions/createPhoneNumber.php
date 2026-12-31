<?php

function createPhoneNumber(array $numbersArray): string
{
    $cadena = "";

    foreach ($numbersArray as $key => $value) {
        if ($key == 0) {
            $cadena .= "(" . $value;
        } elseif ($key == 2) {
            $cadena .= $value . ") ";
        } elseif ($key == 5) {
            $cadena .= $value . "-";
        } else {
            $cadena .= $value;
        }
    }

    return $cadena;
}

return [
    'title' => 'Create Phone Number',
    'topic' => 'Listas',
    'summary' => 'Une diez dígitos con el formato de un teléfono.',
    'kyu' => 6,
    'kata' => '525f50e3b73515a6db000b83',
    'examples' => [
        [[[1, 2, 3, 4, 5, 6, 7, 8, 9, 0]], '(123) 456-7890'],
    ],
];
