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

return [
    'title' => 'Convert string to camel case',
    'topic' => 'Textos',
    'summary' => 'Pasa un texto separado por guiones a camelCase.',
    'kyu' => 6,
    'kata' => '517abf86da9663f1d2000003',
    'examples' => [
        [['the-stealth-warrior'], 'theStealthWarrior'],
        [['The_Stealth_Warrior'], 'TheStealthWarrior'],
    ],
];
