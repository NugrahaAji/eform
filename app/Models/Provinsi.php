<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Provinsi extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'provinsi';
    protected $fillable = ['nama'];
}
