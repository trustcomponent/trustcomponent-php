<?php

namespace TrustComponent;

use GuzzleHttp\ClientInterface;
use TrustComponent\Api\TaxValidationValidationsApi;
use TrustComponent\Api\TaxValidationSchedulesApi;
use TrustComponent\Api\TaxValidationValidationResultsApi;

/** The resources of TaxValidation. */
class TaxValidationModule
{
    private TaxValidationValidationsApi $validations;
    private TaxValidationSchedulesApi $schedules;
    private TaxValidationValidationResultsApi $validationResults;

    public function __construct(ClientInterface $client, Configuration $configuration)
    {
        $this->validations = new TaxValidationValidationsApi($client, $configuration);
        $this->schedules = new TaxValidationSchedulesApi($client, $configuration);
        $this->validationResults = new TaxValidationValidationResultsApi($client, $configuration);
    }

    public function validations(): TaxValidationValidationsApi
    {
        return $this->validations;
    }

    public function schedules(): TaxValidationSchedulesApi
    {
        return $this->schedules;
    }

    public function validationResults(): TaxValidationValidationResultsApi
    {
        return $this->validationResults;
    }
}
