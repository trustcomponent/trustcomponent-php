<?php

namespace TrustComponent\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use TrustComponent\Exception\ConflictException;
use TrustComponent\Exception\LockedException;
use TrustComponent\Exception\NotFoundException;
use TrustComponent\Exception\OperationRetiredException;
use TrustComponent\Exception\RateLimitException;
use TrustComponent\Exception\VerificationTokenInvalidException;
use TrustComponent\TrustComponent;

final class TrustComponentTest extends TestCase
{
    private const ID = 'cc2e2d5e-d1ef-4a7f-a7bd-dec5b37df47a';

    /** @var list<RequestInterface> */
    private array $requests = [];
    /** @var list<string> */
    private array $warnings = [];

    private function client(Response ...$responses): TrustComponent
    {
        $mock = new MockHandler($responses);
        $handler = function (RequestInterface $request, array $options) use ($mock) {
            $this->requests[] = $request;
            return $mock($request, $options);
        };
        return TrustComponent::builder('ak_test')->host('http://localhost')->integration('test-suite/1.0')
            ->logger(fn (string $message) => $this->warnings[] = $message)->handler($handler)->build();
    }

    private static function verificationResult(array $headers = []): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'] + $headers, json_encode([
            'captchaId' => self::ID, 'verificationId' => self::ID, 'verificationPassed' => true, 'score' => 0.3,
            'decisionType' => 'STANDARD', 'decisionAction' => 'ALLOW', 'gatewayFailoverActive' => false, 'riskScoringEnabled' => true,
            'minimalDataModeEnabled' => false, 'origin' => 'https://example.com', 'ipAddress' => '1.2.3.4', 'countryCode' => 'DE',
            'deviceFamily' => 'Desktop', 'operatingSystem' => 'Linux', 'browser' => 'Firefox',
            'verificationStartedAt' => '2020-01-01T13:30:05.941Z', 'verificationFinishedAt' => '2020-01-01T13:30:05.941Z',
            'resultExpiresAt' => '2020-01-01T13:30:05.941Z', 'resultFirstFetchedAt' => '2020-01-01T13:30:05.941Z', 'resultLastFetchedAt' => '2020-01-01T13:30:05.941Z',
        ]));
    }

    private static function problem(int $status, string $code): Response
    {
        return new Response($status, ['Content-Type' => 'application/problem+json'], json_encode(['status' => $status, 'code' => $code, 'detail' => 'detail']));
    }

    public function testSendsKeyUserAgentAndMetadataAndDecodesTheWidgetToken(): void
    {
        $result = $this->client(self::verificationResult())->captcha()->getVerificationResult(base64_encode(json_encode(['verificationId' => self::ID, 'clientFailover' => true])));

        self::assertTrue($result->getVerificationPassed());
        self::assertSame('/captcha/v3/verifications/' . self::ID . '/results', $this->requests[0]->getUri()->getPath());
        self::assertSame('clientFailover=true', $this->requests[0]->getUri()->getQuery());
        self::assertSame('Bearer ak_test', $this->requests[0]->getHeaderLine('Authorization'));
        self::assertStringStartsWith('trustcomponent-php/', $this->requests[0]->getHeaderLine('User-Agent'));
        $metadata = json_decode(base64_decode($this->requests[0]->getHeaderLine('TrustComponent-Sdk')), true);
        self::assertSame('php', $metadata['sdk']);
        self::assertSame('test-suite/1.0', $metadata['integration']);
    }

    public function testAnInvalidWidgetTokenFailsBeforeAnyRequest(): void
    {
        $this->expectException(VerificationTokenInvalidException::class);
        try {
            $this->client(self::verificationResult())->captcha()->getVerificationResult('not-a-token');
        } finally {
            self::assertCount(0, $this->requests);
        }
    }

    public function testRetries503And429WithRetryAfterThenSucceeds(): void
    {
        $this->client(new Response(503), new Response(429, ['Retry-After' => '0']), self::verificationResult())->captcha()->verifications()->getResult(self::ID);

        self::assertCount(3, $this->requests);
    }

    public function testA429WithoutRetryAfterIsFinalAndNotRetried(): void
    {
        try {
            $this->client(new Response(429), self::verificationResult())->captcha()->verifications()->getResult(self::ID);
            self::fail('expected a RateLimitException');
        } catch (RateLimitException) {
            self::assertCount(1, $this->requests);
        }
    }

    public function testProblemDetailsBecomeTypedExceptionsWithTheCodeOfTheApi(): void
    {
        try {
            $this->client(self::problem(404, 'validation_result_not_found'))->taxValidation()->validationResults()->getValidationResult(self::ID);
            self::fail('expected a NotFoundException');
        } catch (NotFoundException $e) {
            self::assertSame('validation_result_not_found', $e->errorCode);
            self::assertSame(404, $e->status);
        }
    }

    public function testAProjectLockedByTrustComponentIsItsOwnException(): void
    {
        try {
            $this->client(self::problem(423, 'project_locked'))->taxValidation()->validationResults()->getValidationResult(self::ID);
            self::fail('expected a LockedException');
        } catch (LockedException $e) {
            self::assertSame('project_locked', $e->errorCode);
        }
    }

    public function testAClientFailoverRejectedByTheGatewayIsAConflict(): void
    {
        $this->expectException(ConflictException::class);
        $this->client(new Response(412, [], '{"reason":"CLIENT_FAILOVER_REJECTED"}'))->captcha()->getVerificationResult(base64_encode(json_encode(['verificationId' => self::ID, 'clientFailover' => true])));
    }

    public function testADeprecatedOperationWarnsOnceARetiredOneAsksForAnUpdate(): void
    {
        $deprecated = ['Deprecation' => '@1799971200', 'Sunset' => 'Thu, 15 Jul 2027 00:00:00 GMT'];
        $tc = $this->client(self::verificationResult($deprecated), self::verificationResult($deprecated), self::problem(410, 'operation_retired'));
        $tc->captcha()->verifications()->getResult(self::ID);
        $tc->captcha()->verifications()->getResult(self::ID);

        self::assertCount(1, $this->warnings);
        self::assertStringContainsString('15 Jul 2027', $this->warnings[0]);
        $this->expectException(OperationRetiredException::class);
        $tc->platform()->events()->getEvents();
    }
}
