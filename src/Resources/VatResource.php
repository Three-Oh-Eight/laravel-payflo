<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

use Illuminate\Support\Facades\Cache;

class VatResource extends Resource
{
    /**
     * Validate an EU VAT number via Payflo's VIES integration.
     *
     * Results are cached for 24 hours.
     *
     * @return array{is_valid: bool, company_name: ?string, company_address: ?string, country_code: ?string, error_message: ?string}
     */
    public function validate(string $vatNumber): array
    {
        $cacheKey = 'payflo_vat_'.md5($vatNumber);

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($vatNumber) {
            $response = $this->request()->post('/vat/validate', [
                'vat_number' => $vatNumber,
            ]);

            return $response->json();
        });
    }
}
