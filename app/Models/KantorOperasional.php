<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class KantorOperasional extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'kantor_operasional'; 

    protected $fillable = ['nama_kantor'];       
}
