<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiValeur extends Model
{
    use HasFactory;

    protected $table = 'kpi_valeurs';

    protected $fillable = ['kpi_definition_id', 'operateur_id', 'region_id', 'periode', 'valeur', 'n'];

    protected function casts(): array
    {
        return [
            'valeur' => 'float',
            'n' => 'integer',
        ];
    }

    public function definition(): BelongsTo
    {
        return $this->belongsTo(KpiDefinition::class, 'kpi_definition_id');
    }

    public function operateur(): BelongsTo
    {
        return $this->belongsTo(Operateur::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
