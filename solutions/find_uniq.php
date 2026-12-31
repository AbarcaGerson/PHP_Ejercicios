<?php

function find_uniq(array $a) {
    $counts = [];
    foreach ($a as $value) {
        $strVal = strval($value);
        if (!isset($counts[$strVal])) {
            $counts[$strVal] = 0;
        }
        $counts[$strVal]++;
    }
    $unico = array_search(1, $counts);
    return $unico + 0;
}
