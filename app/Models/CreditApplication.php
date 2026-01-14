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
        'type',
        'status',
        'response_detail',
        'office_code',
        'office_name',
        'maker',
        'checker',
        'reviewer',
        'validator',
    ];

    protected $dates = ['deleted_at'];

    const STATUS_SUBMIT = 'SUBMITED';
    const STATUS_CHECKED = 'CHECKED';
    const STATUS_REVIEWED = 'REVIEWED';
    const STATUS_APPROVED = 'APPROVED';
    const STATUS_REJECT = 'REJECTED';

    const TYPE_PERORANGAN = 'PEORANGAN';
    const TYPE_KELOMPOK = 'KELOMPOK';
}
