<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BattleLog extends Model
{
    protected $guarded = [];

    public function battle()
    {
        return $this->belongsTo(Battle::class);
    }
}
