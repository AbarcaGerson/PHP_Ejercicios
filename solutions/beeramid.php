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
