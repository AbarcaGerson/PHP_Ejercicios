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
