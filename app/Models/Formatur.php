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

    public function voteDetails()
    {
        return $this->hasMany(VoteDetail::class);
    }
}
