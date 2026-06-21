<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $primaryKey = 'id_tugas';

    public $timestamps = false;

protected $casts = [
    'deadline' => 'datetime',
];

    protected $fillable = [
        'id_materi',
        'id_user',
        'judul_tugas',
        'deskripsi',
        'deadline',
        'file_tugas',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'id_materi', 'id_materi');
    }

    public function pengumpulan()
    {
        return $this->hasMany(
            PengumpulanTugas::class,
            'id_tugas',
            'id_tugas'
        );
    }
}