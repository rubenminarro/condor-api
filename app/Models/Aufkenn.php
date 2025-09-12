<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aufkenn extends Model
{
    protected $connection = 'db2taller';
    protected $table = 'QS36F.AUFKENN';
    public $timestamps = false;

    protected $primaryKey = null;
    public $incrementing = false;

    public function scopeVerificarOt($query, $nroot, $chasis, $filial)
    {
        return $query->fromSub(function ($sub) {
                    $sub->selectRaw("SUBSTR(K00001,1,1) AS filial")
                        ->selectRaw("SUBSTR(K00001,2,6) AS nroot")
                        ->selectRaw("SUBSTR(F00001,1000,1) AS estado")
                        ->selectRaw("SUBSTR(F00001,307,17) AS chasis")
                        ->from('QS36F.AUFKENN')
                        ->whereRaw("SUBSTR(K00001,1,1) <> '%'");
                }, 'ot')
                ->where('nroot', $nroot)
                ->where('filial', $filial)
                ->whereRaw("TRIM(chasis) = ?", [$chasis])
                ->whereRaw("TRIM(estado) = ''");
    }
}
