<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    use HasFactory;

    protected $table = 'penempatans';

    protected $fillable = [
        'siswa_id',
        'tempat_pkl_id',
        'guru_id',
        'tgl_mulai',
        'tgl_selesai',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function tempat_pkl()
    {
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id');
    }

public function guru()
{
    return $this->belongsTo(User::class, 'guru_id');
}

}
