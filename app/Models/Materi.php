<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $primaryKey = 'id_materi';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'youtube_link',
        'file_modul',
        'id_user',
        'id_matpel',
    ];

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function tugas()
    {
        return $this->hasMany(
            Tugas::class,
            'id_materi',
            'id_materi'
        );
    }
}