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
