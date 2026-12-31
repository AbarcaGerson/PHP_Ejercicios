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
