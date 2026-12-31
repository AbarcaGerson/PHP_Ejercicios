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
