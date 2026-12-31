<?php

function likes(array $names): string
{
    $cantidad = count($names);

    switch ($cantidad) {
        case 0:
            return "no one likes this";
        case 1:
            return sprintf('%s likes this', $names[0]);
        case 2:
            return sprintf('%s and %s like this', $names[0], $names[1]);
        case 3:
            return sprintf('%s, %s and %s like this', $names[0], $names[1], $names[2]);
        default:
            $others = $cantidad - 2;

            return sprintf('%s, %s and %s others like this', $names[0], $names[1], $others);
    }
}

return [
    'title' => 'Who likes it?',
    'topic' => 'Textos',
    'summary' => 'Arma el texto de "me gusta" según cuántas personas reaccionaron.',
    'kyu' => 6,
    'kata' => '5266876b8f4bf2da9b000362',
    'examples' => [
        [[['Alex', 'Jacob', 'Mark', 'Max']], 'Alex, Jacob and 2 others like this'],
        [[[]], 'no one likes this'],
        [[['Peter']], 'Peter likes this'],
        [[['Jacob', 'Alex']], 'Jacob and Alex like this'],
        [[['Max', 'John', 'Mark']], 'Max, John and Mark like this'],
    ],
];
