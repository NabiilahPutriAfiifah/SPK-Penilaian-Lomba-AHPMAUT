<?php
// app/Models/KriteriaJuri.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaJuri extends Model
{
use HasFactory;

protected $table = 'kriteria_juri';
protected $primaryKey = 'id_kriteria';

protected $fillable = [
    'id_event',
    'id_lomba',
    'nama_kriteria',
    'deskripsi_kriteria',
    'jenis_kriteria',
    'hasil_bobot_kriteria',
    'alasan',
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