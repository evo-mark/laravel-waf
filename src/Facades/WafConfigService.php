<?php

declare(strict_types=1);

namespace EvoMark\LaravelWaf\Facades;

use EvoMark\LaravelWaf\Services\WafConfigService as ServicesWafConfigService;
use Illuminate\Support\Facades\Facade;

class WafConfigService extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return ServicesWafConfigService::class;
    }
}
