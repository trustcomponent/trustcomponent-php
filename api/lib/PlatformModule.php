<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\PlatformProjectsApi;
use TrustComponent\Api\PlatformEventsApi;

/** The resources of Platform. */
class PlatformModule
{
    private PlatformProjectsApi $projects;
    private PlatformEventsApi $events;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->projects = new PlatformProjectsApi($client, $configuration);
        $this->events = new PlatformEventsApi($client, $configuration);
    }

    public function projects(): PlatformProjectsApi
    {
        return $this->projects;
    }

    public function events(): PlatformEventsApi
    {
        return $this->events;
    }
}
