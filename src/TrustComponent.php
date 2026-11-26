<?php

namespace TrustComponent;

use GuzzleHttp\Client;
use TrustComponent\Generated\Configuration;
use TrustComponent\Generated\Modules\AnalyticsModule;
use TrustComponent\Generated\Modules\MonitoringModule;
use TrustComponent\Generated\Modules\PlatformModule;
use TrustComponent\Generated\Modules\SdkVersion;
use TrustComponent\Generated\Modules\TaxValidationModule;

/**
 * Entry point of the SDK. `new TrustComponent('ak_…')` is all most integrations need;
 * `TrustComponent::builder('ak_…')` changes host, timeouts, retries and the rest.
 */
final class TrustComponent
{
    public const VERSION = SdkVersion::SDK;

    private CaptchaModule $captcha;
    private AnalyticsModule $analytics;
    private MonitoringModule $monitoring;
    private TaxValidationModule $taxValidation;
    private PlatformModule $platform;

    public function __construct(string $apiKey, ?TrustComponentBuilder $settings = null)
    {
        if (trim($apiKey) === '') {
            throw new \InvalidArgumentException('apiKey must not be empty');
        }
        $s = $settings ?? new TrustComponentBuilder($apiKey);
        $client = new Client([
            'handler' => HttpStack::create(trim($apiKey), 'trustcomponent-php/' . SdkVersion::SDK, self::sdkHeader($s->integrationName()), $s->maxRetriesValue(), $s->deprecationWarningsEnabled(), $s->loggerValue(), $s->handlerValue()),
            'connect_timeout' => $s->connectTimeoutValue(),
            'timeout' => $s->timeoutValue(),
            'proxy' => $s->proxyValue(),
            'http_errors' => false,
        ]);
        // The generated serializer reads the boolean format from the default configuration only; the API expects `true`, not `1`.
        Configuration::getDefaultConfiguration()->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
        $configuration = (new Configuration())->setHost(rtrim($s->hostValue(), '/'))->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
        $this->captcha = new CaptchaModule($client, $configuration);
        $this->analytics = new AnalyticsModule($client, $configuration);
        $this->monitoring = new MonitoringModule($client, $configuration);
        $this->taxValidation = new TaxValidationModule($client, $configuration);
        $this->platform = new PlatformModule($client, $configuration);
    }

    public static function builder(string $apiKey): TrustComponentBuilder
    {
        return new TrustComponentBuilder($apiKey);
    }

    public function captcha(): CaptchaModule
    {
        return $this->captcha;
    }

    public function analytics(): AnalyticsModule
    {
        return $this->analytics;
    }

    public function monitoring(): MonitoringModule
    {
        return $this->monitoring;
    }

    public function taxValidation(): TaxValidationModule
    {
        return $this->taxValidation;
    }

    public function platform(): PlatformModule
    {
        return $this->platform;
    }

    private static function sdkHeader(?string $integration): string
    {
        $metadata = ['sdk' => 'php', 'version' => SdkVersion::SDK, 'api' => SdkVersion::API, 'runtime' => 'php/' . PHP_VERSION, 'os' => PHP_OS_FAMILY];
        if ($integration !== null) {
            $metadata['integration'] = $integration;
        }
        return base64_encode((string) json_encode($metadata));
    }
}
