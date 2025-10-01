<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriteria'; // Nama tabel

    protected $primaryKey = 'id_kriteria'; // Primary key

    protected $fillable = [
        'id_event',
        'id_lomba',
        'nama_kriteria',
        'deskripsi_kriteria',
        'bobot_kriteria',
        'jenis_kriteria',
        'hasil_bobot_kriteria'
    ];

    // Relasi ke Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    // Relasi ke Lomba
    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }
}