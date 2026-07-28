<?php

namespace App\Models;

use App\Enums\StatutReclamation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'operateur_id', 'categorie', 'description', 'statut', 'delai'];

    protected function casts(): array
    {
        return [
            'statut' => StatutReclamation::class,
            'delai' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function operateur(): BelongsTo
    {
        return $this->belongsTo(Operateur::class);
    }
}
