<?php

declare(strict_types=1);

namespace EvoMark\LaravelWafLib\Data;

use TypeError;

class Config
{
    protected array $raw;

    protected string $dir;

    public function __construct(?array $testConfig = null, ?string $testDir = null)
    {
        $this->dir = $testDir ?: constant('LARAVEL_WAF_FOLDER');

        if (!empty($testConfig)) {
            $this->raw = $testConfig;
        } else {
            $configFile = rtrim($this->dir, '/\\') . '/config.php';
            $this->raw = require($configFile);
        }
    }

    public function getWafDirectory(): string
    {
        return $this->dir;
    }

    /**
     * Check if the WAF should run for this application
     */
    public function getEnabled(): bool
    {
        $default = false;
        $setting = $this->raw['enabled'] ?? $default;
        if (!is_bool($setting)) {
            throw new TypeError("WAF enabled is invalid");
        }
        return $setting;
    }

    /**
     * Check which mode the WAF should run in
     *
     * - `monitor`: Passive mode. Requests are inspected and rule matches are
     *   logged, but no requests are modified or blocked. Useful for tuning
     *   rules and checking for false positives before turning on protection.
     * - `filter`: Requests are inspected, and any malicious parts that match
     *   a rule are removed or sanitised. The cleaned request then continues
     *   to the application.
     * - `enforce`: Active protection. Requests that match a rule are blocked
     *   and rejected before they reach the application.
     *
     * Defaults to `monitor` if no mode is set.
     *
     * @return 'monitor'|'filter'|'enforce'
     * @throws TypeError If the configured mode is not a recognised option
     */
    public function getMode(): string
    {
        $default = "monitor";
        $setting = $this->raw['mode'] ?? $default;
        if (!in_array($setting, ['monitor', 'filter', 'enforce'])) {
            throw new TypeError("WAF mode is invalid");
        }
        return $setting;
    }

    /**
     * Get IPs that are allowed to act as a proxy
     */
    public function getTrustedProxies(): array
    {
        $default = [];
        $setting = $this->raw['trusted_proxies'] ?? $default;
        if (!is_array($setting)) {
            throw new TypeError("WAF trusted proxies is invalid");
        }
        return array_values(array_filter($setting, fn($ip) => filter_var($ip, FILTER_VALIDATE_IP)));
    }

    public function getBlockedCountries(): array
    {
        $default = [];
        $setting = $this->raw['blocked_countries'] ?? $default;
        if (!is_array($setting)) {
            throw new TypeError("WAF blocked countries is invalid");
        }
        return array_values(
            array_filter($setting, fn($value) => is_string($value) && strlen($value) === 2)
        );
    }

    public function getBlockedIps(): array
    {
        $default = [];
        $setting = $this->raw['blocked_ips'] ?? $default;
        if (!is_array($setting)) {
            throw new TypeError("WAF blocked IPs is invalid");
        }
        return array_values(array_filter($setting, fn($ip) => filter_var($ip, FILTER_VALIDATE_IP)));
    }

    public function getDbCredentials(): array
    {
        $default = [];
        $setting = $this->raw['db'] ?? $default;
        if (!is_array($setting)) {
            throw new TypeError("WAF DB credentials is invalid");
        }
        return $setting;
    }


    public function getRedisCredentials(): array
    {
        $default = [];
        $setting = $this->raw['redis'] ?? $default;
        if (!is_array($setting)) {
            throw new TypeError("WAF Redis credentials is invalid");
        }
        if (!empty($setting['port'])) {
            $setting['port'] = intval($setting['port']);
        }
        return $setting;
    }

    public function getSystemUser(): string
    {
        $default = "";
        $setting = $this->raw['user'] ?? $default;
        if (!is_string($setting)) {
            throw new TypeError("WAF user is invalid");
        }
        return $setting;
    }
}
