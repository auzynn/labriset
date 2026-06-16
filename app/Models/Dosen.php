<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dosen';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_dosen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'nama_dosen',
        'gelar',
        'program_profesi_insinyur',
        'sertifikasi_profesi_industri',
        'bidang_minat',
        'cv',
    ];

    /**
     * Get the user that owns the Dosen profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    /**
     * Get the portfolios (publications) for the Dosen.
     */
    public function portofolio()
    {
        return $this->hasMany(Portofolio::class, 'id_dosen', 'id_dosen');
    }

    /**
     * Get the schedules for the Dosen.
     */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_dosen', 'id_dosen');
    }
}
