<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kddap extends Model
{
    protected $connection = 'db2taller';
    protected $table = 'QS36FIDI.kDDAP';
    public $timestamps = false;

    public function scopeByNroCliente($query, $nroCliente)
    {
        return $query
            ->whereRaw("SUBSTR(K00001,1,8) = CAST(? AS VARCHAR(100))", [strtoupper($nroCliente)])
            ->limit(1);
    }
}
