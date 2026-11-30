<?php

declare(strict_types=1);

namespace EvoMark\LaravelWaf;

use EvoMark\LaravelWaf\Actions\InstallPrependFile;
use EvoMark\LaravelWaf\Actions\ExportConfig;
use EvoMark\LaravelWaf\Facades\WafConfigService;
use EvoMark\LaravelWaf\Services\WafConfigService as ServicesWafConfigService;
use Override;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LaravelWafServiceProvider extends PackageServiceProvider
{
    public $singletons = [
        WafConfigService::class => ServicesWafConfigService::class
    ];

    public function configurePackage(Package $package): void
    {
        $package->name('laravel-waf')
            ->hasConfigFile('waf')
            ->hasMigrations(['laravel_waf__create_waf_rules_table'])
            ->runsMigrations()
            ->hasCommand(ExportConfig::class)
            ->hasInstallCommand(function (InstallCommand $command) {
                $command->publishConfigFile()
                    ->endWith(fn(InstallCommand $command) => app(InstallPrependFile::class)($command));
            });
    }

    #[Override]
    public function packageBooted(): void
    {
        // Re-export on clear too: the pre-boot WAF requires the file, so it is
        // regenerated from the uncached config rather than deleted.
        $this->optimizes(
            optimize: 'waf:config',
            clear: 'waf:config',
            key: 'laravel-waf',
        );
    }
}
