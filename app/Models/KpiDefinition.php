<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiDefinition extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'libelle', 'formule', 'echelle'];

    public function valeurs(): HasMany
    {
        return $this->hasMany(KpiValeur::class);
    }
}
