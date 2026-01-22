<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'complaints';

    protected $fillable = [
        'status',
        'resi_number',
        'esi_number',
        'maker',
        'subject',
        'detail',
        'responder',
        'response_text',
        'response_date',
    ];

    protected $dates = ['deleted_at', 'response_date', 'created_at', 'updated_at'];

    const STATUS_PENDING = 'SUBMITTED';
    const STATUS_RESPONDED = 'RESPONDED';
    const STATUS_CLOSED = 'CLOSED';

}
