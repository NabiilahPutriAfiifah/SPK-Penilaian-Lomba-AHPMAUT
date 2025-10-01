<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';


    protected $fillable = [
        'nama_event',
        'gambar_logo',
        'deskripsi_event',
        'tanggal_mulai_event',
        'tanggal_selesai_event',
        'status_event',
        'buku_panduan',
        'file_opsional_1',
        'file_opsional_2',
        'nama_admin',
        'fee',
    ];
}