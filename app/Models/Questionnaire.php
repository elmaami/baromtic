<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = ['enquete_id', 'langue', 'canal', 'version', 'actif'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'actif' => 'boolean',
        ];
    }

    public function enquete(): BelongsTo
    {
        return $this->belongsTo(Enquete::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
