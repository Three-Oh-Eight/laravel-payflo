<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Facades\Payflo;

beforeEach(function () {
    Http::preventStrayRequests();
});

it('creates a full-refund credit note for an invoice', function () {
    Http::fake([
        'payflo.test/api/v1/invoices/inv-1/credit-note' => Http::response([
            'uuid' => 'cn-1',
            'invoice_uuid' => 'inv-1',
            'amount' => 12000,
            'reason' => 'Customer cancellation',
        ], 201),
    ]);

    $creditNote = Payflo::creditNotes()->create(
        invoiceUuid: 'inv-1',
        fullRefund: true,
        reason: 'Customer cancellation',
    );

    expect($creditNote['uuid'])->toBe('cn-1')
        ->and($creditNote['amount'])->toBe(12000);

    Http::assertSent(function ($request) {
        return $request->method() === 'POST'
            && str_ends_with($request->url(), '/invoices/inv-1/credit-note')
            && $request['full_refund'] === true
            && $request['reason'] === 'Customer cancellation';
    });
});
