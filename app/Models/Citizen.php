<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Citizen extends Model
{
    protected $table = 'citizens';
    protected $primaryKey = 'CID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CID',
        'Name',
        'NIC',
        'Tele',
        'Email',
        'Password',
        'AID',
        'MID',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'AID', 'AID');
    }

    public function municipalCouncil(): BelongsTo
    {
        return $this->belongsTo(MunicipalCouncil::class, 'MID', 'MID');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'CID', 'CID');
    }
}