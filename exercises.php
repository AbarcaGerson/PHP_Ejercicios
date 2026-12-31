<?php

const REQUIRED_FIELDS = ['title', 'topic', 'summary', 'kyu', 'kata', 'examples'];

// Lee los archivos de solutions/ y los agrupa por tema, del más difícil al más fácil.
function exercises(): array
{
    static $topics = [];

    if ($topics !== []) {
        return $topics;
    }

    foreach (glob(__DIR__ . '/solutions/*.php') as $file) {
        $function = basename($file, '.php');
        $exercise = require $file;

        if (! function_exists($function)) {
            throw new Exception("solutions/{$function}.php: la función debe llamarse {$function}.");
        }

        foreach (REQUIRED_FIELDS as $field) {
            if (! is_array($exercise) || empty($exercise[$field])) {
                throw new Exception("solutions/{$function}.php: falta '{$field}'.");
            }
        }

        $topics[$exercise['topic']][$function] = $exercise;
    }

    ksort($topics);

    foreach ($topics as $topic => $exercises) {
        uksort($exercises, function ($a, $b) use ($exercises) {
            return [$exercises[$a]['kyu'], strtolower($a)] <=> [$exercises[$b]['kyu'], strtolower($b)];
        });

        $topics[$topic] = $exercises;
    }

    return $topics;
}
