<?php

function tower_builder(int $n): array {
    $array = [];
    for($i = 1; $i <= $n; $i++){
        $stars = str_repeat('*', $i * 2 - 1);
        $spaces = str_repeat(' ', $n - $i);
        $salida = $spaces . $stars . $spaces;
        $array[] = $salida;
    }

    return $array;
}

return [
    'title' => 'Build Tower',
    'topic' => 'Listas',
    'summary' => 'Construye una torre de asteriscos con los pisos que se pidan.',
    'kyu' => 6,
    'kata' => '576757b1df89ecf5bd00073b',
    'drawing' => true,
    'examples' => [
        [[3], ['  *  ', ' *** ', '*****']],
        [[1], ['*']],
    ],
];
