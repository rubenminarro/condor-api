<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.sucursal';
    protected $primaryKey = 'IdSucursal';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];

    public function scopeByFilial($query, $filialId)
    {
        return $query->where('idsucursal', $filialId);
    }
}
