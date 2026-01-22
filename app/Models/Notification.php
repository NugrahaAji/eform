<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'notifications';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'reference_id',
        'is_read',
    ];

    protected $dates = ['deleted_at'];

    // Type constants
    const TYPE_ACCOUNT_PROPOSAL = 'ACCOUNT_PROPOSAL';
}
