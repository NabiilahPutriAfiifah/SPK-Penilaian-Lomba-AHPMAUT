<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PairwiseComparison extends Model
{
    protected $fillable = ['id_lomba', 'id_event', 'criteria_a_id', 'criteria_b_id', 'value'];

    public function criterionA()
    {
        return $this->belongsTo(Criterion::class, 'criteria_a_id');
    }

    public function criterionB()
    {
        return $this->belongsTo(Criterion::class, 'criteria_b_id');
    }
}