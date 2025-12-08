<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatPkl extends Model
{
    use HasFactory;

    protected $table = 'tempat_pkls';

    protected $fillable = [
        'nama',
        'alamat',
        'pembimbing',
         'nama_pemimpin_dudika',
    'nama_pembimbing_industri',
    'telepon',
    ];
}
