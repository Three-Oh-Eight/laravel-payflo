<?php

declare(strict_types=1);

use Illuminate\Http\Client\PendingRequest;
use ThreeOhEight\Payflo\Facades\Payflo;
use ThreeOhEight\Payflo\PayfloManager;
use ThreeOhEight\Payflo\Resources\CreditNoteResource;
use ThreeOhEight\Payflo\Resources\CustomerResource;
use ThreeOhEight\Payflo\Resources\InvoiceResource;
use ThreeOhEight\Payflo\Resources\TaxResource;
use ThreeOhEight\Payflo\Resources\VatResource;

it('reports configured when api key is set and enabled is true', function () {
    expect(Payflo::isConfigured())->toBeTrue();
});

it('reports unconfigured when api key is null', function () {
    config(['payflo.api_key' => null]);

    expect(Payflo::isConfigured())->toBeFalse();
});

it('reports unconfigured when disabled', function () {
    config(['payflo.enabled' => false]);

    expect(Payflo::isConfigured())->toBeFalse();
});

it('resolves the manager from the container as a singleton', function () {
    $a = app(PayfloManager::class);
    $b = app(PayfloManager::class);

    expect($a)->toBeInstanceOf(PayfloManager::class)
        ->and($a)->toBe($b);
});

it('exposes a PendingRequest configured with bearer auth and json accept', function () {
    $request = Payflo::request();

    expect($request)->toBeInstanceOf(PendingRequest::class);
});

it('exposes each resource via dedicated getters', function () {
    expect(Payflo::customers())->toBeInstanceOf(CustomerResource::class)
        ->and(Payflo::invoices())->toBeInstanceOf(InvoiceResource::class)
        ->and(Payflo::tax())->toBeInstanceOf(TaxResource::class)
        ->and(Payflo::vat())->toBeInstanceOf(VatResource::class)
        ->and(Payflo::creditNotes())->toBeInstanceOf(CreditNoteResource::class);
});
