<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Resources;

use Illuminate\Http\Client\PendingRequest;
use ThreeOhEight\Payflo\PayfloManager;

abstract class Resource
{
    public function __construct(
        protected readonly PayfloManager $manager,
    ) {}

    protected function request(): PendingRequest
    {
        return $this->manager->request();
    }

    protected function unwrap(array $json): array
    {
        return $json['data'] ?? $json;
    }
}
