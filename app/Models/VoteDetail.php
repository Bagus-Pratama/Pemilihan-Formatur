<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoteDetail extends Model
{
    protected $fillable = [
        'vote_id',
        'formatur_id',
    ];

    public function vote()
    {
        return $this->belongsTo(Vote::class);
    }

    public function formatur()
    {
        return $this->belongsTo(Formatur::class);
    }
}
