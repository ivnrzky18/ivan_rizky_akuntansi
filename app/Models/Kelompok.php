<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    protected $table = 'kelompok' ;
    public $timestamps = false ;
    public $incrementing = false;
    
    protected $fillable =['kelompok'];
}