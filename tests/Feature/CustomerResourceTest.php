<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Facades\Payflo;

beforeEach(function () {
    Http::preventStrayRequests();
});

it('creates a customer', function () {
    Http::fake([
        'payflo.test/api/v1/customers' => Http::response([
            'data' => ['id' => 42, 'external_id' => 'crm-1', 'name' => 'Acme B.V.'],
        ], 201),
    ]);

    $customer = Payflo::customers()->create('crm-1', 'Acme B.V.', 'billing@example.com');

    expect($customer['id'])->toBe(42);

    Http::assertSent(function ($request) {
        return $request->method() === 'POST'
            && str_ends_with($request->url(), '/customers')
            && $request['external_id'] === 'crm-1'
            && $request['name'] === 'Acme B.V.'
            && $request['billing_email'] === 'billing@example.com'
            && $request['country_id'] === 150
            && $request->hasHeader('Authorization', 'Bearer test-key');
    });
});

it('finds a customer by external id', function () {
    Http::fake([
        'payflo.test/api/v1/customers*' => Http::response([
            'data' => [['id' => 7, 'external_id' => 'crm-7']],
        ]),
    ]);

    $customer = Payflo::customers()->findByExternalId('crm-7');

    expect($customer)->toBe(['id' => 7, 'external_id' => 'crm-7']);

    Http::assertSent(fn ($r) => $r->method() === 'GET' && $r['external_id'] === 'crm-7');
});

it('returns null when no customer matches the external id', function () {
    Http::fake([
        'payflo.test/api/v1/customers*' => Http::response(['data' => []]),
    ]);

    expect(Payflo::customers()->findByExternalId('missing'))->toBeNull();
});

it('returns the existing id when getOrCreate finds a match', function () {
    Http::fake([
        'payflo.test/api/v1/customers*' => Http::response([
            'data' => [['id' => 99, 'external_id' => 'crm-99']],
        ]),
    ]);

    $id = Payflo::customers()->getOrCreate('crm-99', 'Acme');

    expect($id)->toBe(99);

    Http::assertSentCount(1);
});

it('creates a new customer when getOrCreate finds nothing', function () {
    Http::fakeSequence()
        ->push(['data' => []])
        ->push(['data' => ['id' => 100, 'external_id' => 'crm-100']], 201);

    $id = Payflo::customers()->getOrCreate('crm-100', 'New Co');

    expect($id)->toBe(100);

    Http::assertSentCount(2);
});
