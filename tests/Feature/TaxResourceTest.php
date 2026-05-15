<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Facades\Payflo;

beforeEach(function () {
    Http::preventStrayRequests();
});

it('calculates tax for a B2B EU sale', function () {
    Http::fake([
        'payflo.test/api/v1/tax/calculate' => Http::response([
            'net_amount' => 10000,
            'tax_amount' => 0,
            'gross_amount' => 10000,
            'tax_rate' => 'reverse_charge',
            'tax_rate_percentage' => 0.0,
            'scenario' => 'b2b_eu',
            'is_reverse_charge' => true,
            'formatted' => [],
        ]),
    ]);

    $tax = Payflo::tax()->calculate(
        amount: 100.00,
        buyerCountryCode: 'DE',
        vatNumber: 'DE123456789',
    );

    expect($tax['is_reverse_charge'])->toBeTrue();

    Http::assertSent(function ($request) {
        return $request->method() === 'POST'
            && str_ends_with($request->url(), '/tax/calculate')
            && $request['seller_country_code'] === 'NL'
            && $request['buyer_country_code'] === 'DE'
            && $request['amount'] === 100.00
            && $request['customer_type'] === 'business'
            && $request['vat_number'] === 'DE123456789';
    });
});

it('defaults the customer type to business and omits null vat numbers', function () {
    Http::fake([
        'payflo.test/api/v1/tax/calculate' => Http::response(['tax_amount' => 2100]),
    ]);

    Payflo::tax()->calculate(amount: 100.00, buyerCountryCode: 'NL');

    Http::assertSent(function ($request) {
        return $request['customer_type'] === 'business'
            && ! isset($request['vat_number']);
    });
});
