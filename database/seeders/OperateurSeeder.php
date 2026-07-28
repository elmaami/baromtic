<?php

namespace Database\Seeders;

use App\Models\Operateur;
use Illuminate\Database\Seeder;

class OperateurSeeder extends Seeder
{
    public function run(): void
    {
        $operateurs = [
            ['nom' => 'Sonatel', 'marque' => 'Orange', 'statut' => 'actif'],
            ['nom' => 'Saga Africa Holdings', 'marque' => 'Yas', 'statut' => 'actif'],
            ['nom' => 'Expresso Sénégal', 'marque' => 'Expresso', 'statut' => 'actif'],
        ];

        foreach ($operateurs as $operateur) {
            Operateur::updateOrCreate(['nom' => $operateur['nom']], $operateur);
        }
    }
}
