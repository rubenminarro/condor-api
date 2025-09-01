<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresDetalleMdo extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_detalle_mdo';
    protected $primaryKey = 'iddetallemdo';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];
}
