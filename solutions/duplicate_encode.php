<?php

function duplicate_encode($word){
    $word = strtolower($word);
    return implode('', array_map(function($char) use ($word) {
        return substr_count($word, $char) > 1 ? ')' : '(';
    }, str_split($word)));
}

return [
    'title' => 'Duplicate Encoder',
    'topic' => 'Textos',
    'summary' => 'Escribe "(" si la letra aparece una vez y ")" si se repite.',
    'kyu' => 6,
    'kata' => '54b42f9314d9229fd6000d9c',
    'examples' => [
        [['Success'], ')())())'],
        [['din'], '((('],
        [['recede'], '()()()'],
        [['(( @'], '))(('],
    ],
];
