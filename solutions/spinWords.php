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

return [
    'title' => 'Stop gninnipS My sdroW!',
    'topic' => 'Textos',
    'summary' => 'Invierte las palabras de cinco letras o más.',
    'kyu' => 6,
    'kata' => '5264d2b162488dc400000001',
    'examples' => [
        [['Hey fellow warriors'], 'Hey wollef sroirraw'],
        [['This is a test'], 'This is a test'],
        [['This is another test'], 'This is rehtona test'],
    ],
];
