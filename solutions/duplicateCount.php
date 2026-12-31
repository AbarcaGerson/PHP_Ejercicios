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
