<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sertifikasi';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_sertifikasi';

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
        'id_sertifikasi',
        'id_supervisor',
        'link_sertifikasi',
    ];

    /**
     * Get the supervisor associated with the certification.
     */
    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class, 'id_supervisor', 'id_supervisor');
    }
}
