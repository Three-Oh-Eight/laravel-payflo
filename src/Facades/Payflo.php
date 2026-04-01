<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Facades;

use Illuminate\Support\Facades\Facade;
use ThreeOhEight\Payflo\PayfloManager;
use ThreeOhEight\Payflo\Resources\CreditNoteResource;
use ThreeOhEight\Payflo\Resources\CustomerResource;
use ThreeOhEight\Payflo\Resources\InvoiceResource;
use ThreeOhEight\Payflo\Resources\TaxResource;
use ThreeOhEight\Payflo\Resources\VatResource;

/**
 * @method static bool isConfigured()
 * @method static CustomerResource customers()
 * @method static InvoiceResource invoices()
 * @method static TaxResource tax()
 * @method static VatResource vat()
 * @method static CreditNoteResource creditNotes()
 *
 * @see \ThreeOhEight\Payflo\PayfloManager
 */
class Payflo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PayfloManager::class;
    }
}
