<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
     <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $primaryKey = 'u_id';

    
    public function getCustomIdAttribute()
    {
        return 'U-' . str_pad($this->u_id, 3, '0', STR_PAD_LEFT);
    }
}
}

