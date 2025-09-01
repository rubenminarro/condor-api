<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecGroup extends Model
{
    protected $connection = 'controltiempo';
    protected $table = 'controltiempo.sec_groups';
    protected $primaryKey = 'group_id';
    public $timestamps = false;

    protected $fillable = [
        'group_id',
        'description'
    ];

    public function users()
    {
        return $this->belongsToMany(
            SecUser::class,
            'controltiempo.sec_users_groups',
            'group_id', // FK en pivot hacia SecGroup
            'login'     // FK en pivot hacia SecUser
        );
    }
}
