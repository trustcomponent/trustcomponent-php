<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\CaptchaVerificationsApi;

/** The resources of Captcha. */
abstract class CaptchaModuleBase
{
    private CaptchaVerificationsApi $verifications;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->verifications = new CaptchaVerificationsApi($client, $configuration);
    }

    public function verifications(): CaptchaVerificationsApi
    {
        return $this->verifications;
    }
}
