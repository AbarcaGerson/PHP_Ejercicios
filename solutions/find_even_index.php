<?php

function find_even_index($arr){
    $totalSum = array_sum($arr);
    $leftSum = 0;

    foreach($arr as $index => $value){
        $totalSum -= $value;

        if($leftSum == $totalSum){
            return $index;
        }

        $leftSum += $value;
    }

    return -1;
}

return [
    'title' => 'Equal Sides Of An Array',
    'topic' => 'Listas',
    'summary' => 'Busca la posición donde ambos lados de la lista suman lo mismo.',
    'kyu' => 6,
    'kata' => '5679aa472b8f57fb8c000047',
    'examples' => [
        [[[1, 2, 3, 4, 3, 2, 1]], 3],
        [[[1, 100, 50, -51, 1, 1]], 1],
        [[[20, 10, -80, 10, 10, 15, 35]], 0],
        [[[1, 2, 3]], -1],
    ],
];
