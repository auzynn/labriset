<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'perangkat';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_perangkat';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_perangkat',
        'jenis_perangkat',
        'jumlah',
    ];

    /**
     * Get the statuses for the device.
     */
    public function statuses()
    {
        return $this->hasMany(StatusPerangkat::class, 'id_perangkat', 'id_perangkat');
    }
}
