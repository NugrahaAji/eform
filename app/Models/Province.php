<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Province extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'provinces';

    protected $fillable = [
        'name',
        'cities',
    ];
}
