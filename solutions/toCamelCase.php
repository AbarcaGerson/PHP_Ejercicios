<?php

function toCamelCase(string $cadena): string
{
    $separadas = str_split($cadena);
    $array_resultado = [];
    $guion_abajo = false;
    $guion = false;

    foreach ($separadas as $value) {
        if ($value == '_') {
            $guion_abajo = true;
        }
        if ($value == '-') {
            $guion = true;
        }
    }

    if ($guion_abajo) {
        $resultados = explode("_", $cadena);
        foreach ($resultados as $key => $resultado) {
            if ($key != 0) {
                $array_resultado[] = ucfirst($resultado);
            } else {
                $array_resultado[] = $resultado;
            }
        }
    } elseif ($guion) {
        $resultados = explode("-", $cadena);
        foreach ($resultados as $key => $resultado) {
            if ($key != 0) {
                $array_resultado[] = ucfirst($resultado);
            } else {
                $array_resultado[] = $resultado;
            }
        }
    }

    return implode("", $array_resultado);
}
