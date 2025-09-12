<?php

namespace App\Services;
use App\Models\PresDetalleVarios;

class InsertarDetallesVariosService
{
    public function insertarDetalleVarios(int $idPresupuesto, string $descripcion, int $codigo, int $monto): int
    {
        // Chequea si ya existe un registro "MATERIALES AUXILIARES"
        $existe = PresDetalleVarios::whereRaw("upper(descripcion) = 'MATERIALES AUXILIARES'")
            ->where('estado', 1)
            ->where('idpresupuesto', $idPresupuesto)
            ->count();

        if (trim(strtoupper($descripcion)) === 'MATERIALES AUXILIARES' && $existe == 0) {
            PresDetalleVarios::create([
                'descripcion'  => $descripcion,
                'preciototal'  => $monto,
                'idpresupuesto'=> $idPresupuesto,
                'codigo'       => $codigo,
                'estado'       => 1
            ]);

            return 1;
        }

        return 0;
    }
}
