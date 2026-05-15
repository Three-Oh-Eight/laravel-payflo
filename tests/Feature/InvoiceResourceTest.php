<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Facades\Payflo;

beforeEach(function () {
    Http::preventStrayRequests();
});

it('creates a draft invoice for a customer', function () {
    Http::fake([
        'payflo.test/api/v1/invoices' => Http::response([
            'data' => ['uuid' => 'inv-uuid-1', 'invoice_number' => 'INV-001'],
        ], 201),
    ]);

    $invoice = Payflo::invoices()->for(42)->create(
        lines: [['description' => 'Setup fee', 'quantity' => 1, 'unit_price' => 99.00]],
        notes: 'Q1 services',
    );

    expect($invoice['uuid'])->toBe('inv-uuid-1');

    Http::assertSent(function ($request) {
        return $request->method() === 'POST'
            && str_ends_with($request->url(), '/invoices')
            && $request['customer_id'] === 42
            && $request['currency_id'] === 1
            && $request['notes'] === 'Q1 services'
            && count($request['lines']) === 1;
    });
});

it('throws when creating an invoice without a customer context', function () {
    Payflo::invoices()->create([['description' => 'x', 'quantity' => 1, 'unit_price' => 1.00]]);
})->throws(LogicException::class, 'Customer ID not set');

it('finalizes an invoice', function () {
    Http::fake([
        'payflo.test/api/v1/invoices/uuid-9/finalize' => Http::response(['data' => ['status' => 'finalized']]),
    ]);

    $result = Payflo::invoices()->finalize('uuid-9');

    expect($result)->toBe(['status' => 'finalized']);

    Http::assertSent(fn ($r) => $r->method() === 'POST'
        && str_ends_with($r->url(), '/invoices/uuid-9/finalize'));
});

it('marks an invoice as paid', function () {
    Http::fake([
        'payflo.test/api/v1/invoices/uuid-9/pay' => Http::response(['data' => ['status' => 'paid']]),
    ]);

    $result = Payflo::invoices()->markAsPaid('uuid-9');

    expect($result)->toBe(['status' => 'paid']);
});

it('creates, finalizes, and pays an invoice in one call', function () {
    Http::fake([
        'payflo.test/api/v1/invoices' => Http::response([
            'data' => ['uuid' => 'uuid-99', 'invoice_number' => 'INV-099', 'total' => 120.00],
        ], 201),
        'payflo.test/api/v1/invoices/uuid-99/finalize' => Http::response(['data' => ['status' => 'finalized']]),
        'payflo.test/api/v1/invoices/uuid-99/pay' => Http::response(['data' => ['status' => 'paid']]),
    ]);

    $invoice = Payflo::invoices()->for(42)->createAndFinalize('Annual subscription', 12000);

    expect($invoice['uuid'])->toBe('uuid-99');

    Http::assertSentCount(3);
});

it('imports a historical invoice', function () {
    Http::fake([
        'payflo.test/api/v1/invoices/import' => Http::response([
            'data' => ['uuid' => 'hist-1', 'invoice_number' => 'LEGACY-2024-001'],
        ], 201),
    ]);

    $result = Payflo::invoices()->import(
        customerId: 42,
        invoiceNumber: 'LEGACY-2024-001',
        issueDate: '2024-06-01',
        lines: [['description' => 'Imported', 'quantity' => 1, 'unit_price' => 50.00]],
        paidAt: '2024-06-15',
    );

    expect($result['uuid'])->toBe('hist-1');

    Http::assertSent(function ($request) {
        return $request['invoice_number'] === 'LEGACY-2024-001'
            && $request['status'] === 'paid'
            && $request['skip_pdf'] === true;
    });
});

it('bulk imports historical invoices', function () {
    Http::fake([
        'payflo.test/api/v1/invoices/import/bulk' => Http::response([
            'dispatched' => 2,
            'queue' => 'imports',
            'invoices' => ['uuid-a', 'uuid-b'],
        ]),
    ]);

    $result = Payflo::invoices()->importBulk([
        ['customer_id' => 1, 'currency_id' => 1, 'invoice_number' => 'A', 'issue_date' => '2024-01-01', 'lines' => []],
        ['customer_id' => 2, 'currency_id' => 1, 'invoice_number' => 'B', 'issue_date' => '2024-02-01', 'lines' => []],
    ]);

    expect($result['dispatched'])->toBe(2);

    Http::assertSent(fn ($r) => $r['skip_pdf'] === true && count($r['invoices']) === 2);
});
