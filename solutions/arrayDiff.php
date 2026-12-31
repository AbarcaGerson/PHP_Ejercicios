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
