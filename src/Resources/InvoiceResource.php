<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

use Illuminate\Http\Client\Response;

class InvoiceResource extends Resource
{
    protected ?int $customerId = null;

    /**
     * Set the customer context for chained calls.
     */
    public function for(int $customerId): self
    {
        $this->customerId = $customerId;

        return $this;
    }

    /**
     * Create a draft invoice.
     *
     * @param  array<array{description: string, quantity: int|float, unit_price: float, tax_rate?: float}>  $lines
     * @return array{uuid: string, invoice_number: string, ...}
     */
    public function create(array $lines, ?string $notes = null, ?string $issueDate = null): array
    {
        $response = $this->request()->post('/invoices', array_filter([
            'customer_id' => $this->resolveCustomerId(),
            'currency_id' => config('payflo.currency_id'),
            'issue_date' => $issueDate ?? now()->format('Y-m-d'),
            'lines' => $lines,
            'notes' => $notes,
        ]));

        $response->throw();

        return $this->unwrap($response->json());
    }

    /**
     * Get an invoice by UUID.
     */
    public function find(string $uuid): array
    {
        $response = $this->request()->get("/invoices/{$uuid}");

        return $response->json();
    }

    /**
     * Finalize a draft invoice.
     */
    public function finalize(string $uuid): array
    {
        $response = $this->request()->post("/invoices/{$uuid}/finalize");

        $response->throw();

        return $this->unwrap($response->json());
    }

    /**
     * Mark an invoice as paid.
     */
    public function markAsPaid(string $uuid): array
    {
        $response = $this->request()->post("/invoices/{$uuid}/pay");

        $response->throw();

        return $this->unwrap($response->json());
    }

    /**
     * Download invoice PDF.
     */
    public function downloadPdf(string $uuid): Response
    {
        return $this->request()->get("/invoices/{$uuid}/pdf");
    }

    /**
     * Create, finalize, and mark an invoice as paid in one call.
     *
     * Returns the draft invoice payload from create() — call find() if you
     * need post-finalize totals.
     *
     * @return array{uuid: string, invoice_number: string}
     */
    public function createAndFinalize(string $description, int $amountCents, ?string $notes = null): array
    {
        $lines = [['description' => $description, 'quantity' => 1, 'unit_price' => $amountCents / 100]];

        $invoice = $this->create($lines, $notes);
        $uuid = $invoice['uuid'];

        $this->finalize($uuid);
        $this->markAsPaid($uuid);

        return $invoice;
    }

    /**
     * Import a historical invoice with original invoice number and dates.
     *
     * @param  array<array{description: string, quantity: int|float, unit_price: float}>  $lines
     * @param  array<string, mixed>|null  $metadata
     * @return array{uuid: string, invoice_number: string}
     */
    public function import(
        int $customerId,
        string $invoiceNumber,
        string $issueDate,
        array $lines,
        ?string $paidAt = null,
        ?array $metadata = null,
    ): array {
        $response = $this->request()->post('/invoices/import', array_filter([
            'customer_id' => $customerId,
            'currency_id' => config('payflo.currency_id'),
            'invoice_number' => $invoiceNumber,
            'issue_date' => $issueDate,
            'paid_at' => $paidAt,
            'lines' => $lines,
            'metadata' => $metadata,
            'status' => 'paid',
            'skip_pdf' => true,
        ]));

        $response->throw();

        return $this->unwrap($response->json());
    }

    /**
     * Bulk import historical invoices.
     *
     * @param  array<array{customer_id: int, currency_id: int, invoice_number: string, issue_date: string, lines: array, ...}>  $invoices
     * @return array{dispatched: int, queue: string, invoices: array}
     */
    public function importBulk(array $invoices): array
    {
        $response = $this->request()
            ->timeout(30)
            ->post('/invoices/import/bulk', [
                'invoices' => $invoices,
                'skip_pdf' => true,
            ]);

        $response->throw();

        return $response->json();
    }

    private function resolveCustomerId(): int
    {
        if ($this->customerId === null) {
            throw new \LogicException('Customer ID not set. Use ->for($customerId) before creating an invoice.');
        }

        return $this->customerId;
    }
}
