<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TabelAkuntansiMaster extends Model
{
    protected $table = 'tabel_akuntansi_master';
    protected $primaryKey = 'PerkiraanID';
    public $timestamps = false;

    protected $fillable = [
        'ID Perkiraan', 'NomorPerkiraan', 'NamaPerkiraan', 'tipe', 'induk', 'level',
        'Kelompok', 'normal', 'awal_debet', 'awal_kredit', 'mut_debet',
        'mut_kredit', 'sisa_debet', 'sisa_kredit', 'rl_debet', 'rl_kredit',
        'nrc_debet', 'nrc_kredit'
    ];
}
