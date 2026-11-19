<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    protected $primaryKey = 't_id';

    
    public function getCustomIdAttribute()
    {
        return 'T-' . str_pad($this->t_id, 3, '0', STR_PAD_LEFT);
    }
}
