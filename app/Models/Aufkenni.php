<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aufkenni extends Model
{
    protected $connection = 'db2taller';
    protected $table = 'QS36DDS.AUFKENNI';
    public $timestamps = false;

    protected $primaryKey = null;
    public $incrementing = false;

    public function scopeWithFilialTransform($query)
    {
        return $query->selectRaw("
            CASE
                WHEN CAST(ABTNR AS CHAR) = 'D' AND IDEMPRESA = 1000 THEN 5
                WHEN ABTNR = 2 AND IDEMPRESA = 1000 THEN 1
                WHEN ABTNR = 3 AND IDEMPRESA = 1000 THEN 6
                WHEN ABTNR = 3 AND IDEMPRESA = 3000 THEN 3
                ELSE ABTNR
            END AS idfilial,
            TRIM(AAUFNR) AS nroot,
            TRIM(ASTAT)  AS estado,
            TRIM(CONCAT(AWHC, AFGNR)) AS chasis
        ");
    }

    public function scopeVerificarAstrum($query, $nroot, $chasis, $filialReal)
    {
        return $query->fromSub(function ($sub) {
                    $sub->from('QS36DDS.AUFKENNI as a')
                        ->selectRaw("
                            CASE
                                WHEN CAST(a.ABTNR AS CHAR) = 'D' AND a.IDEMPRESA = 1000 THEN 5
                                WHEN a.ABTNR = 2 AND a.IDEMPRESA = 1000 THEN 1
                                WHEN a.ABTNR = 3 AND a.IDEMPRESA = 1000 THEN 6
                                WHEN a.ABTNR = 3 AND a.IDEMPRESA = 3000 THEN 3
                                ELSE a.ABTNR
                            END AS idfilial,
                            TRIM(a.AAUFNR) AS nroot,
                            TRIM(a.ASTAT)  AS estado,
                            TRIM(CONCAT(a.AWHC, a.AFGNR)) AS chasis
                        ");
                }, 'aukenni')
                ->where('nroot', $nroot)
                ->where('idfilial', $filialReal)
                ->where('chasis', $chasis)
                ->where('estado', '<>', '1');
    }
}
