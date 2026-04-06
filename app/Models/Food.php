<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Food extends Model
{
    use HasFactory;
    protected $table = 't_food';

    protected $fillable = [
        'name',
        'category',
        'price',
        'original_price',
        'image',
        'description',
        'sodium',
        'fiber',
        'vitamin_c',
    ];
}
