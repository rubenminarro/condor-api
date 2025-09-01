<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Model;

class PresHistoricoEstado extends Model
{
    use HasApiTokens;

    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.pres_historico_estado';
    protected $primaryKey = 'idhistorico';
    public $timestamps = false;

    protected $fillable = [
        'idpresupuesto',
        'idestado',
        'fechahora',
        'usuario',
        'montopresupuesto',
    ];
}
