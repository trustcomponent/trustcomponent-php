# OpenAPIClient-php

The public API of every TrustComponent module, authenticated with an API key (`ak_…`). Each operation carries its own version in its path.


## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/OpenAPIClient-php/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



// Configure Bearer authorization: bearerApiKey
$config = TrustComponent\Generated\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new TrustComponent\Generated\Api\AnalyticsServerEventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$analyticsServerEventBatchCreateParams = new \TrustComponent\Generated\Model\AnalyticsServerEventBatchCreateParams(); // \TrustComponent\Generated\Model\AnalyticsServerEventBatchCreateParams | Website, the consent the operator vouches for, and the events

try {
    $result = $apiInstance->createServerEventBatch($analyticsServerEventBatchCreateParams);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsServerEventsApi->createServerEventBatch: ', $e->getMessage(), PHP_EOL;
}

```

## API Endpoints

All URIs are relative to *https://api.trustcomponent.com*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AnalyticsServerEventsApi* | [**createServerEventBatch**](docs/Api/AnalyticsServerEventsApi.md#createservereventbatch) | **POST** /analytics/v1/server-events/batches | Accepts a batch of events from a customer backend
*AnalyticsWebsitesApi* | [**getWebsiteRealtime**](docs/Api/AnalyticsWebsitesApi.md#getwebsiterealtime) | **GET** /analytics/v1/websites/{websiteId}/realtime | Returns the visitors active right now
*AnalyticsWebsitesApi* | [**getWebsiteStatsBreakdowns**](docs/Api/AnalyticsWebsitesApi.md#getwebsitestatsbreakdowns) | **GET** /analytics/v1/websites/{websiteId}/stats/breakdowns | Returns the key figures of a website split by one dimension
*AnalyticsWebsitesApi* | [**getWebsiteStatsConversions**](docs/Api/AnalyticsWebsitesApi.md#getwebsitestatsconversions) | **GET** /analytics/v1/websites/{websiteId}/stats/conversions | Returns the conversions of every goal of a website
*AnalyticsWebsitesApi* | [**getWebsiteStatsOverview**](docs/Api/AnalyticsWebsitesApi.md#getwebsitestatsoverview) | **GET** /analytics/v1/websites/{websiteId}/stats/overview | Returns the key figures of a website for a time range and the period before it
*AnalyticsWebsitesApi* | [**getWebsiteStatsTimeseries**](docs/Api/AnalyticsWebsitesApi.md#getwebsitestatstimeseries) | **GET** /analytics/v1/websites/{websiteId}/stats/timeseries | Returns the key figures of a website per hour or per day
*AnalyticsWebsitesApi* | [**getWebsites**](docs/Api/AnalyticsWebsitesApi.md#getwebsites) | **GET** /analytics/v2/projects/{projectId}/websites | Lists the websites of a project
*CaptchaVerificationsApi* | [**getResult**](docs/Api/CaptchaVerificationsApi.md#getresult) | **GET** /captcha/v3/verifications/{verificationId}/results | Returns the result of a verification
*MonitoringHeartbeatsApi* | [**pingHeartbeat**](docs/Api/MonitoringHeartbeatsApi.md#pingheartbeat) | **POST** /monitoring/v1/heartbeats/{serviceId}/{monitorId} | Registers a heartbeat ping of a heartbeat monitor
*PlatformEventsApi* | [**getEvents**](docs/Api/PlatformEventsApi.md#getevents) | **GET** /platform/v1/events | Returns the audit log events of a time range
*PlatformEventsApi* | [**getEventsOfAgency**](docs/Api/PlatformEventsApi.md#geteventsofagency) | **GET** /platform/v1/agencies/{agencyId}/events | Returns the audit log events of an agency
*PlatformEventsApi* | [**getEventsOfProject**](docs/Api/PlatformEventsApi.md#geteventsofproject) | **GET** /platform/v1/projects/{projectId}/events | Returns the audit log events of a project
*PlatformProjectsApi* | [**getProjects**](docs/Api/PlatformProjectsApi.md#getprojects) | **GET** /platform/v1/projects | Lists the projects the API key reaches
*TaxValidationSchedulesApi* | [**createSchedule**](docs/Api/TaxValidationSchedulesApi.md#createschedule) | **POST** /taxvalidation/v2/projects/{projectId}/schedules | Creates a recurring validation schedule for a project
*TaxValidationSchedulesApi* | [**deleteSchedule**](docs/Api/TaxValidationSchedulesApi.md#deleteschedule) | **DELETE** /taxvalidation/v1/schedules/{scheduleId} | Stops and removes a recurring validation schedule
*TaxValidationValidationResultsApi* | [**getValidationResult**](docs/Api/TaxValidationValidationResultsApi.md#getvalidationresult) | **GET** /taxvalidation/v1/validation-results/{validationResultId} | Returns a single validation result (e.g. the one referenced in a webhook notification)
*TaxValidationValidationsApi* | [**createValidation**](docs/Api/TaxValidationValidationsApi.md#createvalidation) | **POST** /taxvalidation/v2/projects/{projectId}/validations | Validates a tax identifier for a project
*TaxValidationValidationsApi* | [**createValidationBatch**](docs/Api/TaxValidationValidationsApi.md#createvalidationbatch) | **POST** /taxvalidation/v2/projects/{projectId}/validations/batch | Submits multiple validation requests for a project in one call

## Models

- [AnalyticsEventCategoryEnum](docs/Model/AnalyticsEventCategoryEnum.md)
- [AnalyticsRealtime](docs/Model/AnalyticsRealtime.md)
- [AnalyticsRealtimePage](docs/Model/AnalyticsRealtimePage.md)
- [AnalyticsRealtimePoint](docs/Model/AnalyticsRealtimePoint.md)
- [AnalyticsServerEventBatchCreateParams](docs/Model/AnalyticsServerEventBatchCreateParams.md)
- [AnalyticsServerEventBatchEventCommerceCreateParams](docs/Model/AnalyticsServerEventBatchEventCommerceCreateParams.md)
- [AnalyticsServerEventBatchEventCommerceProductCreateParams](docs/Model/AnalyticsServerEventBatchEventCommerceProductCreateParams.md)
- [AnalyticsServerEventBatchEventCreateParams](docs/Model/AnalyticsServerEventBatchEventCreateParams.md)
- [AnalyticsServerEventBatchEventErrorCreateParams](docs/Model/AnalyticsServerEventBatchEventErrorCreateParams.md)
- [AnalyticsServerEventBatchEventRefundCreateParams](docs/Model/AnalyticsServerEventBatchEventRefundCreateParams.md)
- [AnalyticsServerEventBatchResult](docs/Model/AnalyticsServerEventBatchResult.md)
- [AnalyticsServerEventBatchResultDropReasonEnum](docs/Model/AnalyticsServerEventBatchResultDropReasonEnum.md)
- [AnalyticsServerEventBatchResultDropped](docs/Model/AnalyticsServerEventBatchResultDropped.md)
- [AnalyticsStatsBreakdown](docs/Model/AnalyticsStatsBreakdown.md)
- [AnalyticsStatsBreakdownRow](docs/Model/AnalyticsStatsBreakdownRow.md)
- [AnalyticsStatsBreakdownRowPage](docs/Model/AnalyticsStatsBreakdownRowPage.md)
- [AnalyticsStatsConversions](docs/Model/AnalyticsStatsConversions.md)
- [AnalyticsStatsConversionsGoal](docs/Model/AnalyticsStatsConversionsGoal.md)
- [AnalyticsStatsConversionsGoalRevenue](docs/Model/AnalyticsStatsConversionsGoalRevenue.md)
- [AnalyticsStatsDimensionEnum](docs/Model/AnalyticsStatsDimensionEnum.md)
- [AnalyticsStatsFilterMatchModeEnum](docs/Model/AnalyticsStatsFilterMatchModeEnum.md)
- [AnalyticsStatsFilterOperatorEnum](docs/Model/AnalyticsStatsFilterOperatorEnum.md)
- [AnalyticsStatsGranularityEnum](docs/Model/AnalyticsStatsGranularityEnum.md)
- [AnalyticsStatsOverview](docs/Model/AnalyticsStatsOverview.md)
- [AnalyticsStatsTimeseries](docs/Model/AnalyticsStatsTimeseries.md)
- [AnalyticsStatsTimeseriesPoint](docs/Model/AnalyticsStatsTimeseriesPoint.md)
- [AnalyticsStatsTotals](docs/Model/AnalyticsStatsTotals.md)
- [AnalyticsWebsite](docs/Model/AnalyticsWebsite.md)
- [AnalyticsWebsitesPage](docs/Model/AnalyticsWebsitesPage.md)
- [CaptchaVerificationResult](docs/Model/CaptchaVerificationResult.md)
- [PlatformEvent](docs/Model/PlatformEvent.md)
- [PlatformEventActor](docs/Model/PlatformEventActor.md)
- [PlatformEventActorAutomation](docs/Model/PlatformEventActorAutomation.md)
- [PlatformEventActorAutomationKindEnum](docs/Model/PlatformEventActorAutomationKindEnum.md)
- [PlatformEventActorTypeEnum](docs/Model/PlatformEventActorTypeEnum.md)
- [PlatformEventChange](docs/Model/PlatformEventChange.md)
- [PlatformEventChangeOperationEnum](docs/Model/PlatformEventChangeOperationEnum.md)
- [PlatformEventOrigin](docs/Model/PlatformEventOrigin.md)
- [PlatformEventRef](docs/Model/PlatformEventRef.md)
- [PlatformEventSourceEnum](docs/Model/PlatformEventSourceEnum.md)
- [PlatformEventsPage](docs/Model/PlatformEventsPage.md)
- [PlatformProject](docs/Model/PlatformProject.md)
- [PlatformProjectModuleEnum](docs/Model/PlatformProjectModuleEnum.md)
- [PlatformProjectRoleEnum](docs/Model/PlatformProjectRoleEnum.md)
- [PlatformProjectsPage](docs/Model/PlatformProjectsPage.md)
- [TaxValidationMatchStatusEnum](docs/Model/TaxValidationMatchStatusEnum.md)
- [TaxValidationProviderEnum](docs/Model/TaxValidationProviderEnum.md)
- [TaxValidationProviderStatusEnum](docs/Model/TaxValidationProviderStatusEnum.md)
- [TaxValidationSchedule](docs/Model/TaxValidationSchedule.md)
- [TaxValidationScheduleCreateParams](docs/Model/TaxValidationScheduleCreateParams.md)
- [TaxValidationTaxAddress](docs/Model/TaxValidationTaxAddress.md)
- [TaxValidationTaxIdentifierSchemeEnum](docs/Model/TaxValidationTaxIdentifierSchemeEnum.md)
- [TaxValidationValidation](docs/Model/TaxValidationValidation.md)
- [TaxValidationValidationAddressMatch](docs/Model/TaxValidationValidationAddressMatch.md)
- [TaxValidationValidationBatchCreateParams](docs/Model/TaxValidationValidationBatchCreateParams.md)
- [TaxValidationValidationCreateParams](docs/Model/TaxValidationValidationCreateParams.md)
- [TaxValidationValidationFrequencyEnum](docs/Model/TaxValidationValidationFrequencyEnum.md)
- [TaxValidationValidationInput](docs/Model/TaxValidationValidationInput.md)
- [TaxValidationValidationMatch](docs/Model/TaxValidationValidationMatch.md)
- [TaxValidationValidationModeEnum](docs/Model/TaxValidationValidationModeEnum.md)
- [TaxValidationValidationOutcomeEnum](docs/Model/TaxValidationValidationOutcomeEnum.md)
- [TaxValidationValidationRequestStatusEnum](docs/Model/TaxValidationValidationRequestStatusEnum.md)
- [TaxValidationValidationResponseData](docs/Model/TaxValidationValidationResponseData.md)
- [TaxValidationValidationResult](docs/Model/TaxValidationValidationResult.md)
- [TaxValidationValidationScheduleAttachParams](docs/Model/TaxValidationValidationScheduleAttachParams.md)
- [TaxValidationVerificationMethodEnum](docs/Model/TaxValidationVerificationMethodEnum.md)

## Authorization

Authentication schemes defined for the API:
### bearerApiKey

- **Type**: Bearer authentication

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author



## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `0.0.1-beta.3`
    - Generator version: `7.24.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
