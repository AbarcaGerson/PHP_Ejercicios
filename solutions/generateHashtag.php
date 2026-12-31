<?php

function generateHashtag($str) {
    $str = trim($str);
    if ($str === "") {
        return false;
    }

    $response = array_map('ucfirst', explode(' ', $str));
    $hashtag = '#' . implode('', $response);

    if (strlen($hashtag) > 140) {
        return false;
    }

    return $hashtag;
}
