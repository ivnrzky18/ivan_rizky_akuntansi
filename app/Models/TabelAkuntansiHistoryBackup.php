<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TabelAkuntansiHistoryBackup extends Model
{
    use HasFactory;

    protected $table = 'tabel_akuntansi_history_backup';
    protected $primaryKey = 'id_backup';

    protected $fillable = [
        'nama_file',
        'tanggal_backup',
        'id_user'
    ];
}
