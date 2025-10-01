<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianJuri extends Model
{
    use HasFactory;

    protected $table = 'penilaian_juri';
    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_juri', 'id_event', 'id_lomba', 'id_kriteria', 'id_pengumpulan', 'nama_juri', 'nilai_kriteria', 'status_penilaian', 'jenis_kriteria', 'hasil_bobot_kriteria','deskripsi'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }
    

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }

    public function pengumpulan()
    {
        return $this->belongsTo(PengumpulanBerkas::class, 'id_pengumpulan', 'id_pengumpulan');
    }
    
}