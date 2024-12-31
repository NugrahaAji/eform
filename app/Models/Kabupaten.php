<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Kabupaten extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'kabupaten';
    protected $fillable = ['nama'];
}
