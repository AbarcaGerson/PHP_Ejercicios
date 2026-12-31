<?php

function find_uniq(array $a) {
    $counts = [];
    foreach ($a as $value) {
        $strVal = strval($value);
        if (!isset($counts[$strVal])) {
            $counts[$strVal] = 0;
        }
        $counts[$strVal]++;
    }
    $unico = array_search(1, $counts);
    return $unico + 0;
}

return [
    'title' => 'Find the unique number',
    'topic' => 'Listas',
    'summary' => 'Encuentra el único número diferente de la lista.',
    'kyu' => 6,
    'kata' => '585d7d5adb20cf33cb000235',
    'examples' => [
        [[[0, 0, 0.55, 0, 0]], 0.55],
        [[[1, 1, 1, 2, 1, 1]], 2],
    ],
];
