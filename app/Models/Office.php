<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class Office extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'offices';

    protected $fillable = [
        'office_code',
        'name',
        'status',
    ];

    protected $dates = ['deleted_at'];

    // Status constants
    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_FROZEN = 'FROZE';
}
