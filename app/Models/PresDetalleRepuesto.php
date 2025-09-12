<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PresDetalleRepuesto extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_detalle_repuesto';
    protected $primaryKey = 'iddetallerepuesto';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];

    public function scopeParaRechazo($query, $idPresupuesto, $version)
    {
        return $query->where('idpresupuesto', $idPresupuesto)
            ->whereNotIn('iddetallerepuesto', function ($sub) use ($idPresupuesto, $version) {
                $sub->select('iddetalle')
                    ->from(DB::raw("( 
                        SELECT iddetallerepuesto as iddetalle
                        FROM controltiempo.pres_detalle_repuesto
                        WHERE estado = 1
                          AND idpresupuesto = $idPresupuesto
                          AND (
                                (version = $version)
                                OR (
                                    version <> $version
                                    AND iddetallerepuesto NOT IN (
                                        SELECT idrelacion
                                        FROM controltiempo.pres_detalle_repuesto
                                        WHERE estado = 1
                                          AND idrelacion IS NOT NULL
                                    )
                                    AND tieneot = 0
                                )
                                OR tieneot = 1
                            )
                    ) v"));
            });
    }
}
