<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    use HasFactory;

    protected $table = 'lombas'; // Nama tabel di database
    protected $primaryKey = 'id_lomba'; // Ubah primary key ke 'id_lomba'
    public $incrementing = false; // Jika id_lomba bukan auto-increment
    protected $keyType = 'string'; // Jika id_lomba bertipe string
    public $timestamps = false; // Jika tidak ada created_at & updated_at

    protected $fillable = [
        'id_event',
        'nama_lomba',
        'deskripsi_lomba',
        'babak',
        'tanggal_mulai_lomba',
        'tanggal_akhir_lomba',
        'tanggal_mulai_pengumpulan',
        'tanggal_akhir_pengumpulan',
        'turunan_lomba',
        'status_lomba',
        'status_pengumpulan',
        'buku_panduan',
        'file_1',
        'file_2',
        'pilih_juri',
        'pilih_juri_opsional_1',
        'pilih_juri_opsional_2',
        'jumlah_pemenang',
        'tanggal_pengumuman',
        'status_pengumuman',
        'fee',
        'file_berita_acara',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }
}