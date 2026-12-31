<?php

function spinWords(string $str): string {
    $arrayOutput = [];
    $array = [];
    $array = explode(" ", $str);

    foreach($array as $element){
        $sizeElement = strlen($element);
        if($sizeElement>=5){
            $element = strrev($element);
        }

        $arrayOutput[] = $element;
    }

    return implode(' ', $arrayOutput);
}
