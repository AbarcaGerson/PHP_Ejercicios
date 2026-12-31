<?php

function rgb(int $r, int $g, int $b): string
{
    return strtoupper(sprintf('%02s%02s%02s', dechex(hexa_rgb($r)), dechex(hexa_rgb($g)), dechex(hexa_rgb($b))));
}

function hexa_rgb(int $var): int
{
    if ($var > 0) {
        if ($var > 255) {
            $numero_redondeado = min($var, 255);

            return $numero_redondeado;
        } else {
            return $var;
        }
    } else {
        return 0;
    }
}
