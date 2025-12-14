<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'tempat_tanggal_lahir',
        'alamat',
        'jenis_kelamin'
    ];

    protected $hidden = [];
}
