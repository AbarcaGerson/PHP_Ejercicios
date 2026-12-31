<?php

// Ejecuta cada solución, dibuja su tarjeta en cards/ y actualiza la galería del README.
// Uso: php build.php

const CARD_WIDTH = 420;
const CARD_HEIGHT = 210;
const LETTERS_PER_LINE = 44;

function asText(mixed $value): string
{
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_XML1);
}

function codeLines(array $lines, int $y, string $color): string
{
    $svg = '';

    foreach ($lines as $line) {
        $svg .= '  <text x="24" y="' . $y . '" class="code" fill="' . $color . '" xml:space="preserve">' . escape($line) . "</text>\n";
        $y += 20;
    }

    return $svg;
}

function drawCard(string $function, array $exercise): string
{
    [$input] = $exercise['examples'][0];
    $result = $function(...$input);

    $call = $function . '(' . implode(', ', array_map('asText', $input)) . ')';
    $callLines = mb_str_split($call, LETTERS_PER_LINE);
    $resultLines = isset($exercise['drawing']) ? $result : mb_str_split(asText($result), LETTERS_PER_LINE);

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . CARD_WIDTH . '" height="' . CARD_HEIGHT . '" viewBox="0 0 ' . CARD_WIDTH . ' ' . CARD_HEIGHT . '" role="img">' . "\n";
    $svg .= '  <title>' . escape("{$call} = " . asText($result)) . "</title>\n";
    $svg .= "  <style>.code { font: 15px ui-monospace, SFMono-Regular, Consolas, 'Liberation Mono', monospace; } .title { font: 600 16px 'Segoe UI', Helvetica, Arial, sans-serif; } .small { font: 600 12px 'Segoe UI', Helvetica, Arial, sans-serif; }</style>\n";
    $svg .= '  <rect x="1" y="1" width="418" height="208" rx="12" fill="#1f2333" stroke="#4f5b93" stroke-width="2"/>' . "\n";
    $svg .= '  <text x="24" y="36" class="title" fill="#ffffff">' . escape($exercise['title']) . "</text>\n";
    $svg .= '  <rect x="344" y="19" width="54" height="24" rx="12" fill="#ecb613"/>' . "\n";
    $svg .= '  <text x="371" y="35" class="small" fill="#1f2333" text-anchor="middle">' . $exercise['kyu'] . " kyu</text>\n";
    $svg .= '  <line x1="24" y1="54" x2="396" y2="54" stroke="#3a4163"/>' . "\n";
    $svg .= codeLines($callLines, 80, '#b8c0e0');
    $svg .= '  <text x="24" y="128" class="small" fill="#8892bf">RESULTADO</text>' . "\n";
    $svg .= codeLines($resultLines, 150, '#7ee787');

    if (isset($exercise['swatch'])) {
        $svg .= '  <rect x="112" y="134" width="60" height="22" rx="6" fill="#' . $result . '" stroke="#ffffff"/>' . "\n";
    }

    return $svg . "</svg>\n";
}

function drawGallery(array $topics): string
{
    $gallery = '';

    foreach ($topics as $topic => $exercises) {
        $gallery .= "### {$topic}\n\n<p>\n";

        foreach ($exercises as $function => $exercise) {
            $alt = escape($exercise['title'] . ': ' . $exercise['summary']);
            $gallery .= "  <a href=\"solutions/{$function}.php\"><img src=\"cards/{$function}.svg\" width=\"400\" alt=\"{$alt}\"></a>\n";
        }

        $gallery .= "</p>\n\n| Ejercicio | Qué hace | Nivel |\n| --- | --- | --- |\n";

        foreach ($exercises as $function => $exercise) {
            $gallery .= "| [{$function}](solutions/{$function}.php) | {$exercise['summary']} | [{$exercise['kyu']} kyu](https://www.codewars.com/kata/{$exercise['kata']}) |\n";
        }

        $gallery .= "\n";
    }

    return $gallery;
}

$topics = require __DIR__ . '/exercises.php';

foreach ($topics as $exercises) {
    foreach ($exercises as $function => $exercise) {
        require __DIR__ . "/solutions/{$function}.php";
        file_put_contents(__DIR__ . "/cards/{$function}.svg", drawCard($function, $exercise));
    }
}

$readme = file_get_contents(__DIR__ . '/README.md');
$start = '<!-- gallery:start -->';
$end = '<!-- gallery:end -->';
$before = strstr($readme, $start, true);
$after = strstr($readme, $end);
file_put_contents(__DIR__ . '/README.md', $before . $start . "\n\n" . drawGallery($topics) . $after);

echo "Tarjetas y README actualizados.\n";
