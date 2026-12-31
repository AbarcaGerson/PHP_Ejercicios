<?php

function arrayDiff(array $a, array $b): array
{
    $array_salida = [];
    $resultados = array_diff($a, $b);

    foreach ($resultados as $value) {
        $array_salida[] = $value;
    }

    return $array_salida;
}

return [
    'title' => 'Array.diff',
    'topic' => 'Listas',
    'summary' => 'Quita de una lista todos los valores que están en la otra.',
    'kyu' => 6,
    'kata' => '523f5d21c841566fde000009',
    'examples' => [
        [[[1, 2, 2, 3], [2]], [1, 3]],
        [[[1, 2], [1]], [2]],
        [[[], [1, 2]], []],
    ],
];
