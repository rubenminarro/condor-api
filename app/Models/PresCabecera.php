<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Model;

class PresCabecera extends Model
{
    use HasApiTokens;

    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_cabecera';
    protected $primaryKey = 'idpresupuesto';
    public $timestamps = false;

    protected $fillable = [
        '*',
    ];


}
