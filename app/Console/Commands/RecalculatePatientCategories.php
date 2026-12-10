<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\PatientCategory;
use App\Models\Practitioner;
use App\Services\PatientCategorization\PatientCategorizationService;
use Illuminate\Console\Command;

class RecalculatePatientCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'patients:recalculate-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalcula el gasto y la categoría de pacientes por doctor según las facturas de los últimos 12 meses';

    /**
     * Execute the console command.
     */
    public function handle(PatientCategorizationService $service): int
    {
        $pairs = PatientCategory::query()
            ->withTrashed()
            ->select('client_id', 'practitioner_id')
            ->distinct()
            ->get();

        foreach ($pairs as $pair) {
            $client = Client::find($pair->client_id);
            $practitioner = Practitioner::find($pair->practitioner_id);

            if (! $client || ! $practitioner) {
                continue;
            }

            $processed = $service->recalculateForPractitioner($client, $practitioner);
            $this->line("Cliente {$client->id} / doctor {$practitioner->id}: {$processed} pacientes");
        }

        $this->info('Recálculo de categorías de pacientes completado.');

        return self::SUCCESS;
    }
}
