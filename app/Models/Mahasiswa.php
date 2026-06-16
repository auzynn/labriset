<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mahasiswa';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_mahasiswa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'nama_mahasiswa',
        'npm',
        'tempat_lahir',
        'tgl_lahir',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'semester',
    ];

    /**
     * Get the user that owns the Mahasiswa profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    /**
     * Get the certification registrations for the Mahasiswa.
     */
    public function pendaftarSertifikasi()
    {
        return $this->hasMany(PendaftarSertifikasi::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}
