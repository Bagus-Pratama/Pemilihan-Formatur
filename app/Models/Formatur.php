<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formatur extends Model
{
    protected $fillable = [
        'nomor',
        'nama',
        'nomor_ktna',
        'image',
    ];
}
