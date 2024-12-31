<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Kecamatan extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'kecamatan';
    protected $fillable = ['nama'];
}
