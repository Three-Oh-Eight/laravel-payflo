<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use ThreeOhEight\Payflo\Resources\CreditNoteResource;
use ThreeOhEight\Payflo\Resources\CustomerResource;
use ThreeOhEight\Payflo\Resources\InvoiceResource;
use ThreeOhEight\Payflo\Resources\TaxResource;
use ThreeOhEight\Payflo\Resources\VatResource;

class PayfloManager
{
    public function isConfigured(): bool
    {
        return config('payflo.api_key') !== null && config('payflo.enabled') === true;
    }

    public function request(): PendingRequest
    {
        return Http::baseUrl(config('payflo.base_url'))
            ->withToken(config('payflo.api_key'))
            ->acceptJson()
            ->timeout(15)
            ->retry(2, 500);
    }

    public function customers(): CustomerResource
    {
        return new CustomerResource($this);
    }

    public function invoices(): InvoiceResource
    {
        return new InvoiceResource($this);
    }

    public function tax(): TaxResource
    {
        return new TaxResource($this);
    }

    public function vat(): VatResource
    {
        return new VatResource($this);
    }

    public function creditNotes(): CreditNoteResource
    {
        return new CreditNoteResource($this);
    }
}
