<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

class CreditNoteResource extends Resource
{
    /**
     * Create a credit note for an invoice.
     *
     * @return array{uuid: string, invoice_uuid: string, amount: int, reason: ?string}
     */
    public function create(string $invoiceUuid, bool $fullRefund = true, ?string $reason = null): array
    {
        $response = $this->request()->post("/invoices/{$invoiceUuid}/credit-note", array_filter([
            'full_refund' => $fullRefund,
            'reason' => $reason,
        ]));

        return $response->json();
    }
}
