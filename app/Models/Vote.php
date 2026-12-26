<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
     public function details()
    {
        return $this->hasMany(VoteDetail::class);
    }
}
