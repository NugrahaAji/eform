<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'complaints';

    // No $casts for embedded objects — jenssegers/mongodb stores PHP arrays
    // with string keys natively as BSON documents (objects), not JSON strings.
    // Adding 'array' cast would wrongly serialize them as JSON strings.

    protected $fillable = [
        'status',
        'resi_number',
        'office_code',
        'maker',
        'subject',
        'detail',
        'responder',
        'response_text',
        'response_date',
    ];

    protected $dates = ['deleted_at', 'response_date', 'created_at', 'updated_at'];

    const STATUS_PENDING   = 'SUBMITTED';
    const STATUS_RESPONDED = 'RESPONDED';
    const STATUS_CLOSED    = 'CLOSED';
}
