<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = ['id_lomba', 'id_event', 'name', 'description', 'attribute'];

    public function comparisonsA()
    {
        return $this->hasMany(PairwiseComparison::class, 'criteria_a_id');
    }

    public function comparisonsB()
    {
        return $this->hasMany(PairwiseComparison::class, 'criteria_b_id');
    }
}