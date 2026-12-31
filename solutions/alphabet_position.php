<?php

function alphabet_position(string $s): string {
    $arrayWord = str_split($s);
    $positions = array_map('posicionEnAlfabeto', $arrayWord);
    $positions = array_filter($positions, 'is_numeric');
    return implode(' ', $positions);
}

function posicionEnAlfabeto($letra) {
    return ctype_alpha($letra) ? ord(strtolower($letra)) - 96 : '';
}

return [
    'title' => 'Replace With Alphabet Position',
    'topic' => 'Textos',
    'summary' => 'Cambia cada letra por su posición en el alfabeto e ignora lo demás.',
    'kyu' => 6,
    'kata' => '546f922b54af40e1e90001da',
    'examples' => [
        [['Hola, PHP!'], '8 15 12 1 16 8 16'],
        [["The sunset sets at twelve o' clock."], '20 8 5 19 21 14 19 5 20 19 5 20 19 1 20 20 23 5 12 22 5 15 3 12 15 3 11'],
    ],
];
