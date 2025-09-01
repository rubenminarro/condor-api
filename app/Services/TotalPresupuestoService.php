<?php

namespace App\Services;

use App\Models\PresDetalleRepuesto;
use App\Models\PresDetalleMdo;
use App\Models\PresDetalleVarios;
use App\Enums\EstadoPresupuestos;

class TotalPresupuestoService
{
    public function calcularTotal(int $idPresupuesto): int
    {
        $totalRep = PresDetalleRepuesto::where('estado', EstadoPresupuestos::ABIERTO)
            ->where('tienegarantia', 0)
            ->where('idpresupuesto', $idPresupuesto)
            ->sum('precioneto');

        $totalMdo = PresDetalleMdo::where('estado', EstadoPresupuestos::ABIERTO)
            ->where('tienegarantia', 0)
            ->where('idpresupuesto', $idPresupuesto)
            ->sum('precioneto');

        $totalVar = PresDetalleVarios::where('estado', EstadoPresupuestos::ABIERTO)
            ->where('idpresupuesto', $idPresupuesto)
            ->sum('preciototal');

        return (int) ($totalRep + $totalMdo + $totalVar);
    }
}
