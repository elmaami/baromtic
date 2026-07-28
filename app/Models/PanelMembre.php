<?php

namespace App\Models;

use App\Enums\StatutRotation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanelMembre extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'statut_rotation', 'date_entree', 'date_sortie'];

    protected function casts(): array
    {
        return [
            'statut_rotation' => StatutRotation::class,
            'date_entree' => 'date',
            'date_sortie' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
