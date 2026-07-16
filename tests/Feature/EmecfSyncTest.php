<?php

use App\Models\Company;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\EmecfSyncService;
use Codianselme\LaraSygmef\Services\EmecfService;

/**
 * Lot 3 — synchronisation e-MECeF : reprise idempotente d'un UID déjà émis.
 */
test('une facture avec UID en attente est confirmée sans nouvelle soumission (anti-double déclaration)', function () {
    $company = Company::factory()->create();
    $invoice = Invoice::create([
        'company_id' => $company->id,
        'reference' => 'FAC-1',
        'status' => 'paid',
        'issue_date' => now(),
        'total' => 11800,
        'emecf_uid' => 'UID-DEJA-EMIS',
        'emecf_status' => 'pending',
    ]);
    InvoiceItem::create([
        'invoice_id' => $invoice->id,
        'product_name' => 'Article',
        'quantity' => 1,
        'unit_price' => 10000,
        'tax_rate' => 18,
        'subtotal' => 11800,
    ]);

    // Le service package est moqué : submitInvoice NE DOIT PAS être appelé.
    $mock = Mockery::mock(EmecfService::class);
    $mock->shouldNotReceive('submitInvoice');
    $mock->shouldReceive('finalizeInvoice')
        ->once()
        ->with('UID-DEJA-EMIS', 'confirm')
        ->andReturn(['success' => true, 'data' => ['codeMECeFDGI' => 'CODE123', 'qrCode' => 'QR']]);

    $result = (new EmecfSyncService($mock))->syncInvoice($invoice);

    expect($result['success'])->toBeTrue();
    expect($invoice->fresh()->emecf_status)->toBe('confirmed');
    expect($invoice->fresh()->emecf_code)->toBe('CODE123');
});
