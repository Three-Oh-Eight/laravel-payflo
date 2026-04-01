<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

class TaxResource extends Resource
{
    /**
     * Calculate tax for a transaction.
     *
     * @return array{net_amount: int, tax_amount: int, gross_amount: int, tax_rate: string, tax_rate_percentage: float, scenario: string, is_reverse_charge: bool, formatted: array}
     */
    public function calculate(float $amount, string $buyerCountryCode, ?string $vatNumber = null, string $customerType = 'business'): array
    {
        $response = $this->request()->post('/tax/calculate', array_filter([
            'seller_country_code' => 'NL',
            'buyer_country_code' => $buyerCountryCode,
            'amount' => $amount,
            'customer_type' => $customerType,
            'vat_number' => $vatNumber,
        ]));

        return $response->json();
    }
}
