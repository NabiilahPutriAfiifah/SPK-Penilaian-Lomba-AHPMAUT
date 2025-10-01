<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanBerkas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_berkas';
    protected $primaryKey = 'id_pengumpulan';

    protected $fillable = [
        'id_user',
        'id_event',
        'id_lomba',
        'nama_tim',
        'email_ketua',
        'no_telp_ketua',
        'institusi',
        'lomba_diikuti',
        'file_berkas_lomba',
        'status',
        'status_penilaian',
    ];

    protected $casts = [
        'file_berkas_lomba' => 'array', // Mengubah kolom file_berkas_lomba menjadi array (jika multi-file)
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }
}