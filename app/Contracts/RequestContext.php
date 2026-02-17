<?php

namespace App\Contracts;

interface RequestContext
{
    public function requestId(): ?string;

    /**
     * @return array<string, string|null>
     */
    public function traceContext(): array;
}
