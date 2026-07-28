<?php

namespace App\Jobs;

use App\Models\KpiDefinition;
use App\Models\KpiValeur;
use App\Models\Reponse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Tâche planifiée BAROMTIC.
 *
 * Agrège les réponses collectées pour une période (mois de référence, ex. "2027-01")
 * et calcule/publie les indicateurs mensuels (KPI) par opérateur et par région.
 *
 * Correspond au diagramme de séquence du mémoire : en fin de mois, le scheduler
 * déclenche ce job qui lit les réponses, calcule les agrégats, puis met à jour
 * la table kpi_valeurs exposée au tableau de bord public.
 */
class CalculKpiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $periode
    ) {
    }

    public function handle(): void
    {
        Log::info("CalculKpiJob: démarrage du calcul des indicateurs pour la période {$this->periode}");

        $definitions = KpiDefinition::all();

        foreach ($definitions as $definition) {
            $this->calculerPourDefinition($definition);
        }

        Log::info("CalculKpiJob: calcul terminé pour la période {$this->periode}");
    }

    /**
     * Calcule et enregistre la valeur d'un indicateur pour la période courante,
     * ventilée par opérateur (les réponses non rattachées à un opérateur sont ignorées ici).
     */
    protected function calculerPourDefinition(KpiDefinition $definition): void
    {
        // Agrégation simple d'exemple : moyenne des valeurs numériques des réponses
        // rattachées à un opérateur sur la période. La formule réelle de chaque KPI
        // (satisfaction, QoS perçue, etc.) sera affinée dans Claude Code selon le
        // type de question et l'échelle définie (definition->echelle).
        $agregats = Reponse::query()
            ->select('operateur_id', DB::raw('COUNT(*) as n'))
            ->whereNotNull('operateur_id')
            ->whereRaw("to_char(horodatage, 'YYYY-MM') = ?", [$this->periode])
            ->groupBy('operateur_id')
            ->get();

        foreach ($agregats as $ligne) {
            KpiValeur::updateOrCreate(
                [
                    'kpi_definition_id' => $definition->id,
                    'operateur_id' => $ligne->operateur_id,
                    'region_id' => null,
                    'periode' => $this->periode,
                ],
                [
                    // Valeur d'exemple ; à remplacer par le calcul réel du KPI.
                    'valeur' => 0,
                    'n' => $ligne->n,
                ]
            );
        }
    }
}
