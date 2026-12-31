<?php

function rgb(int $r, int $g, int $b): string
{
    return strtoupper(sprintf('%02s%02s%02s', dechex(hexa_rgb($r)), dechex(hexa_rgb($g)), dechex(hexa_rgb($b))));
}

function hexa_rgb(int $var): int
{
    if ($var > 0) {
        if ($var > 255) {
            $numero_redondeado = min($var, 255);

            return $numero_redondeado;
        } else {
            return $var;
        }
    } else {
        return 0;
    }
}

return [
    'title' => 'RGB To Hex Conversion',
    'topic' => 'Números',
    'summary' => 'Convierte un color RGB a hexadecimal y corrige los valores fuera de rango.',
    'kyu' => 5,
    'kata' => '513e08acc600c94f01000001',
    'swatch' => true,
    'examples' => [
        [[148, 0, 211], '9400D3'],
        [[255, 255, 300], 'FFFFFF'],
        [[-20, 0, 0], '000000'],
    ],
];
