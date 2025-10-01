<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilLomba extends Model
{
    use HasFactory;

    protected $table = 'hasil_lomba';
    protected $primaryKey = 'id_hasil_nilai';
    public $timestamps = true;

    protected $fillable = [
        'id_event',
        'id_lomba',
        'id_pengumpulan',
        'id_juri',
        'total_nilai'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }

    public function pengumpulan()
    {
        return $this->belongsTo(PengumpulanBerkas::class, 'id_pengumpulan');
    }

    public function juri()
    {
        return $this->belongsTo(PenilaianJuri::class, 'id_juri');
    }
}