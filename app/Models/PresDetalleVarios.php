<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresDetalleVarios extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_detalle_varios';
    protected $primaryKey = 'iddetallevarios';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];
}
