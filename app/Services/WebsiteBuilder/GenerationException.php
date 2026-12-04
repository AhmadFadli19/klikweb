<?php

namespace App\Services\WebsiteBuilder;

use RuntimeException;

class GenerationException extends RuntimeException
{
    public function __construct(string $message, public readonly int $status = 502)
    {
        parent::__construct($message);
    }
}
