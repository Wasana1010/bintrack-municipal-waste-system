<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $primaryKey = 'r_id';

    
    public function getCustomIdAttribute()
    {
        return 'R-' . str_pad($this->r_id, 3, '0', STR_PAD_LEFT);
    }
}
