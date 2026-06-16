<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'supervisor';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_supervisor';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'no_hp',
        'alamat',
    ];

    /**
     * Get the user that owns the Supervisor profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    /**
     * Get the certifications managed by the Supervisor.
     */
    public function sertifikasi()
    {
        return $this->hasMany(Sertifikasi::class, 'id_supervisor', 'id_supervisor');
    }

    /**
     * Get the certification registrations managed by the Supervisor.
     */
    public function pendaftarSertifikasi()
    {
        return $this->hasMany(PendaftarSertifikasi::class, 'id_supervisor', 'id_supervisor');
    }
}
