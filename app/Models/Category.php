<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $primaryKey = 'cat_id';

    
    public function getCustomIdAttribute()
    {
        return 'Cat-' . str_pad($this->u_id, 3, '0', STR_PAD_LEFT);
    }
}
