<?php

namespace App\Services;

use App\Models\Aufkenn;
use App\Models\Aufkenni;

class OtService
{
    public function verificarOtAbierta(string $nroOt, string $chasis, int $filial, int $filialReal): int
    {
        
        $cant = Aufkenn::verificarOt($nroOt, $chasis, $filial)->count();

        if ($cant > 0) {
            return $cant;
        }

        $cant = Aufkenni::verificarAstrum($nroOt, $chasis, $filialReal)->count();

        return $cant;
    }
}
