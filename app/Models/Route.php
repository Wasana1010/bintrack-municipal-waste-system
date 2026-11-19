<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $primaryKey = 'rep_id';

    
    public function getCustomIdAttribute()
    {
        return 'Rep-' . str_pad($this->rep_id, 3, '0', STR_PAD_LEFT);
    }
}
