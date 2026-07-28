<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'code', 'type_zone'];

    public function communes(): HasMany
    {
        return $this->hasMany(Commune::class);
    }

    public function kpiValeurs(): HasMany
    {
        return $this->hasMany(KpiValeur::class);
    }
}
