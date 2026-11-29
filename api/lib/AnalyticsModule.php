<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\AnalyticsServerEventsApi;
use TrustComponent\Api\AnalyticsWebsitesApi;

/** The resources of Analytics. */
class AnalyticsModule
{
    private AnalyticsServerEventsApi $serverEvents;
    private AnalyticsWebsitesApi $websites;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->serverEvents = new AnalyticsServerEventsApi($client, $configuration);
        $this->websites = new AnalyticsWebsitesApi($client, $configuration);
    }

    public function serverEvents(): AnalyticsServerEventsApi
    {
        return $this->serverEvents;
    }

    public function websites(): AnalyticsWebsitesApi
    {
        return $this->websites;
    }
}
