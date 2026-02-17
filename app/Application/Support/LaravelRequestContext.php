<?php

namespace App\Application\Support;

use App\Contracts\RequestContext;
use Illuminate\Http\Request;

class LaravelRequestContext implements RequestContext
{
    public function __construct(private readonly Request $request)
    {
    }

    public function requestId(): ?string
    {
        $attribute = $this->request->attributes->get('request_id');

        return is_string($attribute) ? $attribute : $this->request->header('X-Request-Id');
    }

    /**
     * @return array<string, string|null>
     */
    public function traceContext(): array
    {
        return [
            'request_id' => $this->requestId(),
            'user_agent' => $this->request->userAgent(),
        ];
    }
}
