<?php

namespace App\Pms;

use App\Pms\Contracts\PmsApi;
use App\Pms\Services\LegacyPmsApi;
use App\Services\MewsPmsApi;
use InvalidArgumentException;

class PmsApiFactory
{
    public function make(string $provider): PmsApi
    {
        return match ($provider) {
            'legacy' => new LegacyPmsApi,
            'mews' => new MewsPmsApi,
            default => throw new InvalidArgumentException("Unsupported PMS provider: {$provider}"),
        };
    }
}
