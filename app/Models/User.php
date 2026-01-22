<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;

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
        'office_name',
        'employee_card_file',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $dates = ['deleted_at'];

    const ROLE_SUPER_ADMIN = 'SUPER_ADMIN';
    const ROLE_KEPALA_CABANG = 'KEPALA_CABANG';
    const ROLE_SUPERVISOR = 'SUPERVISOR';
    const ROLE_HELPDESK = 'HELPDESK';
    const ROLE_CS = 'CS';
}
