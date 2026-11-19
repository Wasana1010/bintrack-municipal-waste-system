<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $primaryKey = 's_id';

    
    public function getCustomIdAttribute()
    {
        return 'S-' . str_pad($this->s_id, 3, '0', STR_PAD_LEFT);
    }
}
