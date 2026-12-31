<?php

function duplicateCount(string $text): int
{
    $characters = str_split(strtoupper($text));
    $char_count = array_count_values($characters);
    $count_repeat = 0;

    foreach ($char_count as $char => $count) {
        if ($count > 1) {
            $count_repeat++;
        }
    }

    return $count_repeat;
}

return [
    'title' => 'Counting Duplicates',
    'topic' => 'Textos',
    'summary' => 'Cuenta cuántos caracteres se repiten, sin importar las mayúsculas.',
    'kyu' => 6,
    'kata' => '54bf1c2cd5b56cc47f0007a1',
    'examples' => [
        [['hello world'], 2],
        [['abcde'], 0],
        [['aabBcde'], 2],
    ],
];
