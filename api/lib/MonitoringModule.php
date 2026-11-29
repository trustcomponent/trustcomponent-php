<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\MonitoringMonitorsApi;

/** The resources of Monitoring. */
class MonitoringModule
{
    private MonitoringMonitorsApi $monitors;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->monitors = new MonitoringMonitorsApi($client, $configuration);
    }

    public function monitors(): MonitoringMonitorsApi
    {
        return $this->monitors;
    }
}
