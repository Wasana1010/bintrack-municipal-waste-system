<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $primaryKey = 'co_id';

    
    public function getCustomIdAttribute()
    {
        return 'C-' . str_pad($this->co_id, 3, '0', STR_PAD_LEFT);
    }
}
