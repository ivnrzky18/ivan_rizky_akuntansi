<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hjurnal extends Model
{
    protected $table = 'hjurnal';
    public $timestamps = false ;

    protected $fillable = [
        'NomorJurnal',
        'JurnalKode',
        'TanggalSelesai',
    ];
}