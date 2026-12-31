<?php

function human_readable(int $seconds): string
{
    if ($seconds >= 0) {
        $horas = intdiv($seconds, 3600);
        $segundos = $seconds % 3600;
        $minutos = intdiv($segundos, 60);
        $segundos = $segundos % 60;

        if ($horas < 10) {
            $horas = '0' . $horas;
        }
        if ($minutos < 10) {
            $minutos = '0' . $minutos;
        }
        if ($segundos < 10) {
            $segundos = '0' . $segundos;
        }

        return $horas . ':' . $minutos . ':' . $segundos;
    }

    return '00:00:00';
}

return [
    'title' => 'Human Readable Time',
    'topic' => 'Números',
    'summary' => 'Convierte segundos al formato HH:MM:SS.',
    'kyu' => 5,
    'kata' => '52685f7382004e774f0001f7',
    'examples' => [
        [[86399], '23:59:59'],
        [[0], '00:00:00'],
        [[359999], '99:59:59'],
    ],
];
