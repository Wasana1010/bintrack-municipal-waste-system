<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MunicipalCouncil extends Model
{
    protected $primaryKey = 'm_id';

    
    public function getCustomIdAttribute()
    {
        return 'M-' . str_pad($this->m_id, 3, '0', STR_PAD_LEFT);
    }
}
