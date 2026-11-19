<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $primaryKey = 'a_id';

    
    public function getCustomIdAttribute()
    {
        return 'A-' . str_pad($this->a_id, 3, '0', STR_PAD_LEFT);
    }
}
