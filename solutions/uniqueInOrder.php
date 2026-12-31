<?php

function uniqueInOrder($iterable): array
{
    $integer = [];

    if (gettype($iterable) == "array") {
        $integer = $iterable;
        $iterable = implode($iterable);
    }

    preg_match_all('/(.)\1*/', $iterable, $matches);
    $base = $matches[1];

    if (count($integer) > 0) {
        if (gettype($integer[0]) == "string") {
            return $base;
        }

        $base = array_map('intval', $base);
    }

    return $base;
}
