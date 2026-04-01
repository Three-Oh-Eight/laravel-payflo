<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Exceptions;

use Illuminate\Http\Client\Response;

class PayfloException extends \RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?Response $response = null,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function fromResponse(Response $response, string $context = ''): self
    {
        $body = $response->json('message') ?? $response->body();
        $prefix = $context ? "{$context}: " : '';

        return new self(
            message: "{$prefix}Payflo API returned {$response->status()}: {$body}",
            response: $response,
            code: $response->status(),
        );
    }
}
