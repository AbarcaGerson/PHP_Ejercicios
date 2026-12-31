<?php

function dashatize(int $num): string {
    // Convertir el número a una cadena, manejar números negativos.
    $numStr = (string)abs($num);
    $result = '';

    for ($i = 0; $i < strlen($numStr); $i++) {
        if ($numStr[$i] % 2 != 0) {
            // Agregar guiones alrededor de números impares.
            $result .= '-' . $numStr[$i] . '-';
        } else {
            $result .= $numStr[$i];
        }
    }

    // Reemplazar dobles guiones con uno solo y eliminar guiones al principio y al final.
    $result = trim(str_replace('--', '-', $result), '-');

    return $result;
}

return [
    'title' => 'Dashatize it',
    'topic' => 'Números',
    'summary' => 'Pone guiones alrededor de cada dígito impar.',
    'kyu' => 6,
    'kata' => '58223370aef9fc03fd000071',
    'examples' => [
        [[974302], '9-7-4-3-02'],
        [[274], '2-7-4'],
        [[6815], '68-1-5'],
    ],
];
