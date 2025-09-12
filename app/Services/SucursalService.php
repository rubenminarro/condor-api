<?php

namespace App\Services;

use App\Models\Sucursal;

class SucursalService
{
    public function sucursalId(int $filialId): int
    {
        $sucursal = Sucursal::byFilial($filialId)->first();

        $sucursalId = ($sucursal->db2idfilialreal) ? $sucursal->db2idfilialreal: 0;

        return $sucursalId;
    }
}
