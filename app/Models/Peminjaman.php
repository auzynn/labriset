<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'peminjaman_lab';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_peminjaman_lab';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'id_ruangan_lab',
        'id_perangkat',
        'tgl_peminjaman',
        'tgl_selesai_peminjaman',
        'keterangan_keperluan',
    ];

    /**
     * Get the user who made the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    /**
     * Get the lab room for this reservation.
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan_lab', 'id_ruangan_lab');
    }
}
