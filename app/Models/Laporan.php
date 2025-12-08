<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'siswa_id',
          'tanggal_laporan',
        'tempat_pkl',
        'nama_instruktur',
        'nama_guru_pembimbing',
        'nama_proyek',
        'perencanaan',
        'pelaksanaan',
        'hasil',
        'minggu_ke',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}

