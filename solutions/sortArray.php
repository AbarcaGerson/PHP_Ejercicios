<?php

function sortArray(array $arr) : array {
    $impares = array_filter($arr, function($value){
        return $value % 2 != 0;
    });

    sort($impares);

    foreach($arr as $index => $value){
        if($value % 2 != 0){
            $arr[$index] = array_shift($impares);
        }
    }

    return $arr;
}

return [
    'title' => 'Sort the odd',
    'topic' => 'Listas',
    'summary' => 'Ordena los impares y deja los pares en su lugar.',
    'kyu' => 6,
    'kata' => '578aa45ee9fd15ff4600090d',
    'examples' => [
        [[[5, 8, 6, 3, 4]], [3, 8, 6, 5, 4]],
        [[[7, 1]], [1, 7]],
        [[[9, 8, 7, 6, 5, 4, 3, 2, 1, 0]], [1, 8, 3, 6, 5, 4, 7, 2, 9, 0]],
    ],
];
