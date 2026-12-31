<?php

function createPhoneNumber(array $numbersArray): string
{
    $cadena = "";

    foreach ($numbersArray as $key => $value) {
        if ($key == 0) {
            $cadena .= "(" . $value;
        } elseif ($key == 2) {
            $cadena .= $value . ") ";
        } elseif ($key == 5) {
            $cadena .= $value . "-";
        } else {
            $cadena .= $value;
        }
    }

    return $cadena;
}
