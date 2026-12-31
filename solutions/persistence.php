<?php

function persistence(int $num, int $count = 0) {
    if ($num < 10) {
        return $count;
    } else {
        $product = array_product(str_split($num));
        return persistence($product, $count + 1);
    }
}

return [
    'title' => 'Persistent Bugger.',
    'topic' => 'Números',
    'summary' => 'Cuenta cuántas veces se multiplican los dígitos hasta quedar en uno solo.',
    'kyu' => 6,
    'kata' => '55bf01e5a717a0d57e0000ec',
    'examples' => [
        [[999], 4],
        [[39], 3],
        [[4], 0],
    ],
];
