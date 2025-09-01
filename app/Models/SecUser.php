<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecUser extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.sec_users';
    protected $primaryKey = 'login';
    public $timestamps = false;

    protected $fillable = [
        'login',
        'email',
        'IdSucursal',
        'active'
    ];

    public function groups()
    {
        return $this->belongsToMany(
            SecGroup::class,
            'controltiempo.sec_users_groups', // tabla pivot
            'login',     // FK en pivot hacia SecUser
            'group_id'   // FK en pivot hacia SecGroup
        );
    }
}
