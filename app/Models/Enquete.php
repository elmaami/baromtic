<?php

namespace App\Models;

use App\Enums\EnqueteStatut;
use App\Enums\MethodeEnquete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquete extends Model
{
    use HasFactory;

    protected $fillable = ['theme', 'periode', 'methode', 'statut', 'description'];

    protected function casts(): array
    {
        return [
            'methode' => MethodeEnquete::class,
            'statut' => EnqueteStatut::class,
        ];
    }

    public function questionnaires(): HasMany
    {
        return $this->hasMany(Questionnaire::class);
    }
}
