<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class CreditApplication extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'credit_applications';

    // No $casts for embedded objects — jenssegers/mongodb stores PHP arrays
    // with string keys natively as BSON documents (objects), not JSON strings.
    // Adding 'array' cast would wrongly serialize them as JSON strings.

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
    const STATUS_SUCCESS   = 'SUCCESS';
    const STATUS_REJECTED  = 'REJECTED';
}
