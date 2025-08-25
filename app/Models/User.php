<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'sec_users';

    protected $primaryKey = 'login'; 

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'login',
        'name',
        'email',
        'pswd',
        'active',
    ];

    protected $hidden = [
        'pswd',
    ];

    public function scopeByLogin(Builder $query,  string $login): Builder
    {
        return $query->where('login', $login)
                     ->where('active', 'Y');
    }
}
