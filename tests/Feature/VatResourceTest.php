<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Facades\Payflo;

beforeEach(function () {
    Http::preventStrayRequests();
    Cache::flush();
});

it('validates a VAT number through the API', function () {
    Http::fake([
        'payflo.test/api/v1/vat/validate' => Http::response([
            'is_valid' => true,
            'company_name' => 'Test Company B.V.',
            'company_address' => 'Test Street 1, Rotterdam',
            'country_code' => 'NL',
            'error_message' => null,
        ]),
    ]);

    $result = Payflo::vat()->validate('NL123456789B01');

    expect($result['is_valid'])->toBeTrue()
        ->and($result['company_name'])->toBe('Test Company B.V.');

    Http::assertSent(function ($request) {
        return $request->method() === 'POST'
            && str_ends_with($request->url(), '/vat/validate')
            && $request['vat_number'] === 'NL123456789B01';
    });
});

it('caches the second lookup for the same VAT number', function () {
    Http::fake([
        'payflo.test/api/v1/vat/validate' => Http::response(['is_valid' => true]),
    ]);

    Payflo::vat()->validate('NL123456789B01');
    Payflo::vat()->validate('NL123456789B01');

    Http::assertSentCount(1);
});
