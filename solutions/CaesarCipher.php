<?php

function CaesarCipher(String $letra, int $saltos): String {
    $palabraFinal = '';

    foreach (str_split($letra) as $char) {
        if (!ctype_alpha($char)) {
            $palabraFinal .= $char;
            continue;
        }

        $char = strtolower($char);
        $nuevo_valor = ((ord($char) - 97 + $saltos + 26) % 26) + 97;
        $palabraFinal .= strtoupper(chr($nuevo_valor));
    }

    return $palabraFinal;
}

return [
    'title' => 'Caesar Cipher Helper',
    'topic' => 'Textos',
    'summary' => 'Cifra un texto moviendo cada letra varias posiciones en el alfabeto.',
    'kyu' => 5,
    'kata' => '526d42b6526963598d0004db',
    'examples' => [
        [['Codewars', 5], 'HTIJBFWX'],
        [['BFKKQJX', -5], 'WAFFLES'],
    ],
];
