<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'model',
        'image',
        'produced_on',
        'mf_id',
    ];

    protected $casts = [
        'produced_on' => 'date',
    ];

    public function mf()
    {
        return $this->belongsTo(Mf::class);
    }
}
