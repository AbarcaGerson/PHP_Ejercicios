<?php

function hamming(string $a, string $b): int
{
    $array_salida1 = str_split($a);
    $array_salida2 = str_split($b);
    $contador = 0;

    for ($i = 0; $i < count($array_salida1); $i++) {
        if ($array_salida1[$i] != $array_salida2[$i]) {
            $contador++;
        }
    }

    return $contador;
}

return [
    'title' => 'Hamming Distance',
    'topic' => 'Textos',
    'summary' => 'Cuenta en cuántas posiciones se diferencian dos textos del mismo largo.',
    'kyu' => 6,
    'kata' => '5410c0e6a0e736cf5b000e69',
    'examples' => [
        [['espresso', 'Expresso'], 2],
        [['I like turtles', 'I like turkeys'], 3],
        [['Hello World', 'Hello World'], 0],
    ],
];
