<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPeserta extends Model
{
    use HasFactory;
    
    protected $table = 'pendaftaran_peserta';
    protected $primaryKey = 'id_pendaftaran'; // Primary key
    protected $fillable = [
        'id_user', 'id_event', 'id_lomba', 'nama_tim', 'email_ketua', 'no_telp_ketua', 'jumlah_tim',
        'anggota_tim', 'foto_anggota', 'email_anggota', 'lomba_diikuti', 'bukti_transfer', 'institusi', 'status'
    ];

    // Casting JSON agar bisa langsung digunakan sebagai array di Laravel
    protected $casts = [
        'anggota_tim' => 'array',
        'foto_anggota' => 'array',
        'email_anggota' => 'array',
    ];
}