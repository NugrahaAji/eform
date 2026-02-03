<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class CreditApplication extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'credit_applications';

    protected $fillable = [
        'resi_number',
        'status',
        'response_detail',
        'office_code',
        'maker',
        'checker',
    ];

    protected $dates = ['deleted_at', 'checked_date', 'created_at', 'updated_at'];

    const STATUS_SUBMITTED = 'SUBMITTED';
    const STATUS_SUCCESS = 'SUCCESS';
    const STATUS_REJECTED = 'REJECTED';
}
