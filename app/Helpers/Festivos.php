<?php

namespace App\Helpers;

class Festivos
{
    private array $festivos = [];

    private int $ano;

    private int $pascuaMes;

    private int $pascuaDia;

    public function __construct(?int $ano = null)
    {
        $this->ano = $ano ?? (int) date('Y');
        $pascua = easter_date($this->ano);
        $this->pascuaMes = (int) date('m', $pascua);
        $this->pascuaDia = (int) date('d', $pascua);

        $this->festivos[$this->ano][1][1] = true;   // Primero de Enero
        $this->festivos[$this->ano][5][1] = true;   // Día del Trabajo
        $this->festivos[$this->ano][7][20] = true;  // Independencia 20 de Julio
        $this->festivos[$this->ano][8][7] = true;   // Batalla de Boyacá
        $this->festivos[$this->ano][12][8] = true;  // Inmaculada Concepción
        $this->festivos[$this->ano][12][25] = true; // Navidad

        $this->calculaEmiliani(1, 6);               // Reyes Magos
        $this->calculaEmiliani(3, 19);              // San José
        $this->calculaEmiliani(6, 29);              // San Pedro y San Pablo
        if ($this->ano >= 2026) {
            $this->calculaEmiliani(7, 9);           // Virgen de Chiquinquirá (Ley 2578 de 2026)
        }
        $this->calculaEmiliani(8, 15);              // Asunción
        $this->calculaEmiliani(10, 12);             // Descubrimiento de América
        $this->calculaEmiliani(11, 1);              // Todos los Santos
        $this->calculaEmiliani(11, 11);             // Independencia de Cartagena

        $this->otrasFechasCalculadas(-2);           // Jueves Santo
        $this->otrasFechasCalculadas(-1);           // Viernes Santo
        $this->otrasFechasCalculadas(43, true);     // Ascensión del Señor
        $this->otrasFechasCalculadas(64, true);     // Corpus Christi
        $this->otrasFechasCalculadas(71, true);     // Sagrado Corazón
    }

    private function calculaEmiliani(int $mesFestivo, int $diaFestivo): void
    {
        $dd = (int) date('w', mktime(0, 0, 0, $mesFestivo, $diaFestivo, $this->ano));
        $offset = match ($dd) {
            0 => 1,
            2 => 6,
            3 => 5,
            4 => 4,
            5 => 3,
            6 => 2,
            default => 0,
        };

        $ts = mktime(0, 0, 0, $mesFestivo, $diaFestivo + $offset, $this->ano);
        $mes = (int) date('n', $ts);
        $dia = (int) date('j', $ts);
        $this->festivos[$this->ano][$mes][$dia] = true;
    }

    private function otrasFechasCalculadas(int $cantidadDias, bool $siguienteLunes = false): void
    {
        $ts = mktime(0, 0, 0, $this->pascuaMes, $this->pascuaDia + $cantidadDias, $this->ano);
        $mes = (int) date('n', $ts);
        $dia = (int) date('j', $ts);

        if ($siguienteLunes) {
            $this->calculaEmiliani($mes, $dia);
        } else {
            $this->festivos[$this->ano][$mes][$dia] = true;
        }
    }

    public function esFestivo(int $dia, int $mes): bool
    {
        return isset($this->festivos[$this->ano][$mes][$dia]);
    }
}
