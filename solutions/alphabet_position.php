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
