<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'kode_referal',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function materi()
    {
        return $this->hasMany(Materi::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(PengumpulanTugas::class, 'id_user');
    }
}