<?php

function find_even_index($arr){
    $totalSum = array_sum($arr);
    $leftSum = 0;

    foreach($arr as $index => $value){
        $totalSum -= $value;

        if($leftSum == $totalSum){
            return $index;
        }

        $leftSum += $value;
    }

    return -1;
}
