<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresDetalleRepuesto extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_detalle_repuesto';
    protected $primaryKey = 'iddetallerepuesto';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];
}
