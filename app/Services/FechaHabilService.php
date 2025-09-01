<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FechaHabilService
{
    public function siguienteDiaHabil(string $fecha, int $cantDias, int $empresa, int $filial): string
    {
        $fecha = Carbon::parse($fecha);
        $diasRestantes = $cantDias;

        while ($diasRestantes > 0) {
            $diaSemana = $fecha->dayOfWeek; // 0=domingo, 1=lunes, ... 6=sábado

            // Si es viernes, saltar al sábado
            if ($diaSemana === 5) { // 5 = viernes
                $fecha->addDay();
            }

            // Verificar feriados globales
            $feriado = DB::table('controltiempo.dias_excepcionales')
                ->where('tipodia', 0)
                ->whereDate('fecha', $fecha->toDateString())
                ->count();

            // Verificar no hábiles por empresa y filial
            $noHabil = DB::table('controltiempo.dias_excepcionales')
                ->where('tipodia', 1)
                ->whereDate('fecha', $fecha->toDateString())
                ->where('empresa', $empresa)
                ->where('filial', $filial)
                ->count();

            if ($diaSemana === 6) { // sábado
                $fecha->addDay();
            } elseif (($feriado + $noHabil) > 0) {
                $fecha->addDay();
            } else {
                $fecha->addDay();
                $diasRestantes--;
            }
        }

        return $fecha->toDateString();
    }
}
