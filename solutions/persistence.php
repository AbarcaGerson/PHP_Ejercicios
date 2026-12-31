<?php

function persistence(int $num, int $count = 0) {
    if ($num < 10) {
        return $count;
    } else {
        $product = array_product(str_split($num));
        return persistence($product, $count + 1);
    }
}
