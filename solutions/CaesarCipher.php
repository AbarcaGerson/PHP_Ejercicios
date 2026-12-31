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
