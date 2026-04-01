<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

class CustomerResource extends Resource
{
    /**
     * Create a customer in Payflo.
     *
     * @param  array<string, mixed>  $extra  Additional fields (country_id, address, phone, etc.)
     * @return array{id: int, name: string, external_id: string, ...}
     */
    public function create(string|int $externalId, string $name, ?string $billingEmail = null, array $extra = []): array
    {
        $response = $this->request()->post('/customers', array_filter([
            'external_id' => (string) $externalId,
            'name' => $name,
            'billing_email' => $billingEmail,
            'country_id' => config('payflo.country_id'),
            ...$extra,
        ]));

        $response->throw();

        $data = $this->unwrap($response->json());

        if (! is_array($data) || ! isset($data['id'])) {
            throw new \RuntimeException('Payflo createCustomer: unexpected response: '.$response->body());
        }

        return $data;
    }

    /**
     * Find a customer by external ID.
     *
     * @return array{id: int, name: string, external_id: string, ...}|null
     */
    public function findByExternalId(string|int $externalId): ?array
    {
        $response = $this->request()->get('/customers', [
            'external_id' => (string) $externalId,
        ]);

        $response->throw();

        $data = $this->unwrap($response->json());

        return ! empty($data) ? $data : null;
    }

    /**
     * Get or create a customer by external ID.
     *
     * Returns the Payflo customer ID.
     */
    public function getOrCreate(string|int $externalId, string $name, ?string $billingEmail = null): int
    {
        $existing = $this->findByExternalId($externalId);

        if ($existing) {
            return $existing['id'];
        }

        $customer = $this->create($externalId, $name, $billingEmail);

        return $customer['id'];
    }
}
