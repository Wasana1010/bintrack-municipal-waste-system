<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    public function getCustomIdAttribute()
    {
        return 'C-' . str_pad($this->c_id, 3, '0', STR_PAD_LEFT);
    }
}
