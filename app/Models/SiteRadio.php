<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteRadio extends Model
{
    use HasFactory;

    protected $table = 'site_radios';

    protected $fillable = ['operateur_id', 'commune_id', 'techno', 'lat', 'lon'];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lon' => 'decimal:7',
        ];
    }

    public function operateur(): BelongsTo
    {
        return $this->belongsTo(Operateur::class);
    }

    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }

    public function kpiQos(): HasMany
    {
        return $this->hasMany(KpiQos::class);
    }
}
