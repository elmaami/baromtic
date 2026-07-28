<?php

namespace Database\Seeders;

use App\Models\KpiDefinition;
use Illuminate\Database\Seeder;

class KpiDefinitionSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            ['code' => 'SAT_GLOBALE', 'libelle' => 'Satisfaction globale', 'echelle' => 'note/10', 'formule' => 'Moyenne des notes de satisfaction globale'],
            ['code' => 'SAT_RESEAU', 'libelle' => 'Satisfaction qualité réseau', 'echelle' => 'note/10', 'formule' => 'Moyenne des notes de qualité réseau perçue'],
            ['code' => 'SAT_DATA', 'libelle' => 'Satisfaction Internet mobile', 'echelle' => 'note/10', 'formule' => 'Moyenne des notes de satisfaction data'],
            ['code' => 'SAT_SAV', 'libelle' => 'Satisfaction service client', 'echelle' => 'note/10', 'formule' => 'Moyenne des notes de satisfaction SAV'],
            ['code' => 'SAT_TARIF', 'libelle' => 'Satisfaction tarifaire', 'echelle' => 'note/10', 'formule' => 'Moyenne des notes de satisfaction sur les tarifs'],
            ['code' => 'NPS', 'libelle' => 'Net Promoter Score', 'echelle' => 'score', 'formule' => '% promoteurs - % détracteurs'],
            ['code' => 'TAUX_RECLAM', 'libelle' => 'Taux de réclamation', 'echelle' => '%', 'formule' => 'Réclamations / répondants'],
        ];

        foreach ($definitions as $definition) {
            KpiDefinition::updateOrCreate(['code' => $definition['code']], $definition);
        }
    }
}
