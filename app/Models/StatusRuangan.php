<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusRuangan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'status_ruangan_lab';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_status_ruangan_lab';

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
        'id_status_ruangan_lab',
        'id_ruangan_lab',
        'status_ruangan_lab',
    ];

    /**
     * Get the room associated with this status.
     */
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan_lab', 'id_ruangan_lab');
    }
}
