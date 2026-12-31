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

return [
    'title' => 'Unique In Order',
    'topic' => 'Listas',
    'summary' => 'Quita los elementos iguales que están juntos y conserva el orden.',
    'kyu' => 6,
    'kata' => '54e6533c92449cc251001667',
    'examples' => [
        [['ABBCcAD'], ['A', 'B', 'C', 'c', 'A', 'D']],
        [['AAAABBBCCDAABBB'], ['A', 'B', 'C', 'D', 'A', 'B']],
        [[[1, 2, 2, 3, 3]], [1, 2, 3]],
        [[['a', 'b', 'b']], ['a', 'b']],
    ],
];
