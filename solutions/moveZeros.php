<?php

function moveZeros(array $items): array
{
    $array_salida = [];
    $array_salida2 = [];

    for ($i = 0; $i < count($items); $i++) {
        if ($items[$i] === 0) {
            $array_salida[] = $items[$i];
        } else {
            $array_salida2[] = $items[$i];
        }
    }

    return array_merge($array_salida2, $array_salida);
}

return [
    'title' => 'Moving Zeros To The End',
    'topic' => 'Listas',
    'summary' => 'Mueve los ceros al final sin cambiar el orden de lo demás.',
    'kyu' => 5,
    'kata' => '52597aa56021e91c93000cb0',
    'examples' => [
        [[[1, 2, 0, 1, 0, 1, 0, 3, 0, 1]], [1, 2, 1, 1, 3, 1, 0, 0, 0, 0]],
    ],
];
