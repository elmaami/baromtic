<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Operateur extends Model
{
    use HasFactory;

    protected $table = 'operateurs';

    protected $fillable = ['nom', 'marque', 'statut'];

    public function siteRadios(): HasMany
    {
        return $this->hasMany(SiteRadio::class);
    }

    public function kpiValeurs(): HasMany
    {
        return $this->hasMany(KpiValeur::class);
    }

    public function reclamations(): HasMany
    {
        return $this->hasMany(Reclamation::class);
    }
}
