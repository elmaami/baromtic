<?php

namespace App\Models;

use App\Enums\TypeQuestion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['questionnaire_id', 'type', 'libelle', 'options_json', 'ordre', 'obligatoire'];

    protected function casts(): array
    {
        return [
            'type' => TypeQuestion::class,
            'options_json' => 'array',
            'ordre' => 'integer',
            'obligatoire' => 'boolean',
        ];
    }

    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(Reponse::class);
    }
}
