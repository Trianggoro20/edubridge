<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_tugas';

    protected $primaryKey = 'id_kumpul';

    public $timestamps = false;

    protected $fillable = [
        'id_tugas',
        'id_user',
        'nama_lengkap',
        'file_jawaban',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'id_tugas', 'id_tugas');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}