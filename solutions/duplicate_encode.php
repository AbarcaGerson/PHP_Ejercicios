<?php

function duplicate_encode($word){
    $word = strtolower($word);
    return implode('', array_map(function($char) use ($word) {
        return substr_count($word, $char) > 1 ? ')' : '(';
    }, str_split($word)));
}
