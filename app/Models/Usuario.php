<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'tbl_users';
    protected $primaryKey = 'id_users';
    public $timestamps = false;

    protected $fillable = [
        'email_users',
        'password_users',
        'nick_name_users',
        'first_name_users',
        'last_name_users',
        'register_date_users',
    ];

    protected $hidden = ['password_users'];

    protected $casts = [
        'register_date_users' => 'datetime',
    ];
}
