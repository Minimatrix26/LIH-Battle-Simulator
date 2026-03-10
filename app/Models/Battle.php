<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Battle extends Model
{
    protected $guarded = []; // Allows mass assignment for all columns

    public function logs()
    {
        return $this->hasMany(BattleLog::class);
    }
}
