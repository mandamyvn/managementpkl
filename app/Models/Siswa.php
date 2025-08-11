<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'user_id',
        'sekolah',
        'jurusan',
    ];
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }



}
