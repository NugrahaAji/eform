<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class WilayahPengajuan extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'wilayah_pengajuan';
    protected $fillable = ['wilayah'];
}