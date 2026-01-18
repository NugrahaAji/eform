<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class User extends Model implements AuthenticatableContract
{
    use Authenticatable, SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'npp',
        'role',
        'office_code',
        'employee_card_file',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'role' => 'string',
        'office_code' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    // Role constants
    const ROLE_SUPER_ADMIN = 'SUPER_ADMIN';
    const ROLE_KEPALA_CABANG = 'KEPALA_CABANG';
    const ROLE_SUPERVISOR = 'SUPERVISOR';
    const ROLE_HELPDESK = 'HELPDESK';
    const ROLE_CS = 'CS';
}
