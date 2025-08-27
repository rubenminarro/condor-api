<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fzstadat extends Model
{
    protected $connection = 'db2taller';
    protected $table = 'QS36F.FZSTADAT';
    public $timestamps = false;

    public function scopeByMatricula($query, $matricula)
    {
        return $query
            ->whereRaw("SUBSTR(k00001, 1, 1) = '5'")
            ->whereRaw("REPLACE(SUBSTR(f00001, 217, 12), ' ', '') = CAST(? AS VARCHAR(100))", [strtoupper($matricula)]);
    }
}
