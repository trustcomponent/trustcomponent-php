<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\ConsentBannersApi;
use TrustComponent\Api\ConsentScansApi;

/** The resources of Consent. */
class ConsentModule
{
    private ConsentBannersApi $banners;
    private ConsentScansApi $scans;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->banners = new ConsentBannersApi($client, $configuration);
        $this->scans = new ConsentScansApi($client, $configuration);
    }

    public function banners(): ConsentBannersApi
    {
        return $this->banners;
    }

    public function scans(): ConsentScansApi
    {
        return $this->scans;
    }
}
