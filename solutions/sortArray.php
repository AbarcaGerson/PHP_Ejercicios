<?php

function sortArray(array $arr) : array {
    $impares = array_filter($arr, function($value){
        return $value % 2 != 0;
    });

    sort($impares);

    foreach($arr as $index => $value){
        if($value % 2 != 0){
            $arr[$index] = array_shift($impares);
        }
    }

    return $arr;
}
