<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $primaryKey = 'v_id';

    
    public function getCustomIdAttribute()
    {
        return 'V-' . str_pad($this->v_id, 3, '0', STR_PAD_LEFT);
    }
}
