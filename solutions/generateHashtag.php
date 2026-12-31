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

return [
    'title' => 'The Hashtag Generator',
    'topic' => 'Textos',
    'summary' => 'Convierte una frase en un hashtag, o devuelve false si queda vacío o pasa de 140 caracteres.',
    'kyu' => 5,
    'kata' => '52449b062fb80683ec000024',
    'examples' => [
        [['codewars is nice'], '#CodewarsIsNice'],
        [[''], false],
        [[str_repeat('a', 140)], false],
    ],
];
