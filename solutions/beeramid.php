<?php

function beeramid($bonus, $price) {
    $totalCans = floor($bonus / $price);
    $level = 0;

    while ($totalCans >= pow($level + 1, 2)) {
        $level++;
        $totalCans -= pow($level, 2);
    }

    return $level;
}

return [
    'title' => 'Beeramid',
    'topic' => 'Números',
    'summary' => 'Calcula cuántos niveles completos tiene la pirámide de latas que alcanza con un bono.',
    'kyu' => 5,
    'kata' => '51e04f6b544cf3f6550000c1',
    'examples' => [
        [[1500, 2], 12],
        [[5000, 3], 16],
    ],
];
