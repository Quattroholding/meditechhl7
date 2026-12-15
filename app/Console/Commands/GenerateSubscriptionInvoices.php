<?php

namespace App\Console\Commands;

use App\Models\ClientInvoice;
use App\Services\SubscriptionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class GenerateSubscriptionInvoices extends Command
{
    protected $signature = 'subscriptions:generate-invoices
        {--dry-run : Simula la generación dentro de una transacción, sin cobros ni notificaciones, y revierte todos los cambios}
        {--subscription= : Limita la generación a la suscripción con este ID}
        {--ignore-due-date : Ignora next_billing_date (requiere --dry-run y --subscription)}';

    protected $description = 'Generate invoices for subscriptions that are due for renewal';

    public function handle(SubscriptionService $subscriptionService): int
    {
        $subscriptionId = $this->option('subscription') !== null ? (int) $this->option('subscription') : null;
        $ignoreDueDate = (bool) $this->option('ignore-due-date');

        if ($ignoreDueDate && (! $this->option('dry-run') || $subscriptionId === null)) {
            $this->error('--ignore-due-date solo se permite con --dry-run y --subscription.');

            return Command::FAILURE;
        }

        if ($this->option('dry-run')) {
            return $this->runDryRun($subscriptionService, $subscriptionId, $ignoreDueDate);
        }

        $this->info('Starting invoice generation process...');

        $count = $subscriptionService->processRenewals($subscriptionId);

        $this->info("Generated {$count} invoices successfully.");

        return Command::SUCCESS;
    }

    /**
     * Ejecuta la generación dentro de una transacción que siempre se revierte.
     * Desactiva el cobro automático y las notificaciones para que la simulación no tenga efectos externos.
     */
    private function runDryRun(SubscriptionService $subscriptionService, ?int $subscriptionId, bool $ignoreDueDate): int
    {
        $this->warn('MODO DRY-RUN: los cambios se revertirán al final, no se cobra ni se envía nada.');

        Notification::fake();
        config()->set('services.neopayments.enabled', false);

        $lastInvoiceId = (int) ClientInvoice::withoutGlobalScopes()->max('id');

        DB::beginTransaction();

        try {
            $count = $subscriptionService->processRenewals($subscriptionId, $ignoreDueDate);

            $this->info("Facturas simuladas: {$count}");

            $invoices = ClientInvoice::withoutGlobalScopes()
                ->with('items')
                ->where('id', '>', $lastInvoiceId)
                ->orderBy('id')
                ->get();

            foreach ($invoices as $invoice) {
                $this->newLine();
                $this->line("Factura #{$invoice->id} (suscripción {$invoice->subscription_id}) periodo {$invoice->period_start} a {$invoice->period_end}");

                foreach ($invoice->items as $item) {
                    $this->line(sprintf('  - %s | %s | %s', $item->description, $item->type->value, number_format((float) $item->total, 2)));
                }

                $this->line(sprintf(
                    '  Subtotal: %s | Descuento: %s | ITBMS: %s | Total: %s',
                    number_format((float) $invoice->subtotal, 2),
                    number_format((float) $invoice->discount_amount, 2),
                    number_format((float) $invoice->tax_amount, 2),
                    number_format((float) $invoice->total, 2),
                ));
            }
        } finally {
            DB::rollBack();
        }

        $this->newLine();
        $this->info('Simulación terminada. Todos los cambios fueron revertidos.');

        return Command::SUCCESS;
    }
}
