<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commune extends Model
{
    use HasFactory;

    protected $fillable = ['region_id', 'nom', 'code'];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function siteRadios(): HasMany
    {
        return $this->hasMany(SiteRadio::class);
    }

    public function menages(): HasMany
    {
        return $this->hasMany(Menage::class);
    }
}
