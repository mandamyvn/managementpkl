<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nama_lengkap',
        'nis',
        'sekolah',
        'jurusan',
        'alamat',
        'telepon',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
    ];

    

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function penempatan()
{
    return $this->hasOne(Penempatan::class, 'siswa_id');
}

  public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

}
