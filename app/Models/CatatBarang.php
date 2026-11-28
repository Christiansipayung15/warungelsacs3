<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatBarang extends Model
{
    use HasFactory;

    protected $table = 'catat_barangs';

    protected $fillable = [
        'name',
    ];
}