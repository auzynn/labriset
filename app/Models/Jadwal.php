<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jadwal';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_jadwal';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_jadwal',
        'id_dosen',
        'id_ruangan_lab',
        'nama_praktikum',
        'jadwal',
        'jumlah_mahasiswa',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'jadwal' => 'datetime',
    ];

    /**
     * Get the lecturer (Dosen) associated with the schedule.
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    /**
     * Get the room (Ruangan) associated with the schedule.
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan_lab', 'id_ruangan_lab');
    }
}
