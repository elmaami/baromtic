<?php

namespace App\Models;

use App\Enums\SourceReponse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id', 'user_id', 'menage_id', 'operateur_id',
        'valeur', 'horodatage', 'source',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'array',
            'horodatage' => 'datetime',
            'source' => SourceReponse::class,
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function menage(): BelongsTo
    {
        return $this->belongsTo(Menage::class);
    }

    public function operateur(): BelongsTo
    {
        return $this->belongsTo(Operateur::class);
    }
}
