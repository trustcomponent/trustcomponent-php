<?php

namespace TrustComponent;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Promise\Create;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use TrustComponent\Exception\ConnectionException;
use TrustComponent\Exception\TrustComponentException;

/**
 * The single HTTP path of the SDK: adds key and metadata, retries what the API reserves for retries
 * (429 with Retry-After, 502/503/504, no response at all), warns once per deprecated operation and turns every
 * other non-2xx answer into a typed TrustComponentException before the generated code sees it. Every write carries an
 * Idempotency-Key (the caller's or a new one) that stays the same across the retries, so a retry never acts twice.
 */
final class HttpStack
{
    private const RETRYABLE_STATUS = [502, 503, 504];
    private const MAX_RETRY_AFTER_SECONDS = 60;
    private const WRITE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /** @var array<string, true> */
    private static array $warnedOperations = [];

    private static ?string $scopedIdempotencyKey = null;

    /**
     * @template T
     * @param callable(): T $call
     * @return T
     */
    public static function withIdempotencyKey(string $key, callable $call): mixed
    {
        $outer = self::$scopedIdempotencyKey;
        self::$scopedIdempotencyKey = $key;
        try {
            return $call();
        } finally {
            self::$scopedIdempotencyKey = $outer;
        }
    }

    /** @param callable(string): void $logger */
    public static function create(string $apiKey, string $userAgent, string $sdkHeader, int $maxRetries, bool $deprecationWarnings, $logger, ?callable $handler = null): HandlerStack
    {
        $stack = HandlerStack::create($handler);
        $stack->unshift(self::errors($deprecationWarnings, $logger), 'tc_errors');
        $stack->push(Middleware::mapRequest(fn (RequestInterface $request) => $request
            ->withHeader('Authorization', "Bearer {$apiKey}")
            ->withHeader('User-Agent', $userAgent)
            ->withHeader('TrustComponent-Sdk', $sdkHeader)), 'tc_headers');
        // Outside the retry, so every attempt of one call carries the same key.
        $stack->push(Middleware::mapRequest(static fn (RequestInterface $request) => in_array($request->getMethod(), self::WRITE_METHODS, true) && !$request->hasHeader('Idempotency-Key')
            ? $request->withHeader('Idempotency-Key', self::$scopedIdempotencyKey ?? self::newIdempotencyKey())
            : $request), 'tc_idempotency');
        // The connection mapping has to wrap the retry, otherwise it renames a ConnectException before the retry sees it.
        $stack->push(self::connectionErrors(), 'tc_connection');
        $stack->push(Middleware::retry(self::decider($maxRetries), self::delay()), 'tc_retry');
        return $stack;
    }

    private static function errors(bool $deprecationWarnings, callable $logger): callable
    {
        return static fn (callable $next) => static fn (RequestInterface $request, array $options) => $next($request, $options)->then(
            static function (ResponseInterface $response) use ($request, $deprecationWarnings, $logger) {
                if ($deprecationWarnings && $response->hasHeader('Deprecation')) {
                    self::warnDeprecated($request, $response, $logger);
                }
                $status = $response->getStatusCode();
                if ($status >= 200 && $status < 300) {
                    return $response;
                }
                $problem = json_decode((string) $response->getBody(), true);
                throw TrustComponentException::of($status, is_array($problem) ? $problem : null, self::retryAfterSeconds($response));
            },
        );
    }

    private static function decider(int $maxRetries): callable
    {
        return static function (int $retries, RequestInterface $request, ?ResponseInterface $response = null, ?\Throwable $error = null) use ($maxRetries): bool {
            if ($retries >= $maxRetries) {
                return false;
            }
            if (self::isWithoutResponse($error)) {
                return true;
            }
            if ($response === null) {
                return false;
            }
            $retryAfter = self::retryAfterSeconds($response);
            if ($retryAfter !== null && $retryAfter > self::MAX_RETRY_AFTER_SECONDS) {
                return false;
            }
            return in_array($response->getStatusCode(), self::RETRYABLE_STATUS, true) || ($response->getStatusCode() === 429 && $retryAfter !== null);
        };
    }

    private static function delay(): callable
    {
        return static function (int $retries, ?ResponseInterface $response = null, ?RequestInterface $request = null): int {
            $retryAfter = $response === null ? null : self::retryAfterSeconds($response);
            return $retryAfter !== null ? $retryAfter * 1000 : min(500 * 2 ** ($retries - 1), 8000) + random_int(0, 250);
        };
    }

    private static function connectionErrors(): callable
    {
        return static fn (callable $next) => static fn (RequestInterface $request, array $options) => $next($request, $options)->otherwise(
            static function ($reason) {
                if (self::isWithoutResponse($reason)) {
                    throw new ConnectionException('TrustComponent API not reachable: ' . $reason->getMessage(), 0, null, null, null, $reason);
                }
                return Create::rejectionFor($reason);
            },
        );
    }

    // Guzzle reports only some cURL failures as ConnectException; a failed certificate check (cURL 60) or an empty
    // reply (cURL 52) is a RequestException without a response.
    private static function isWithoutResponse(mixed $error): bool
    {
        return $error instanceof ConnectException || ($error instanceof RequestException && !$error->hasResponse());
    }

    private static function newIdempotencyKey(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    private static function retryAfterSeconds(ResponseInterface $response): ?int
    {
        if (!$response->hasHeader('Retry-After')) {
            return null;
        }
        $value = $response->getHeaderLine('Retry-After');
        if (is_numeric($value)) {
            return max(0, (int) $value);
        }
        $date = strtotime($value);
        return $date === false ? null : max(0, $date - time());
    }

    private static function warnDeprecated(RequestInterface $request, ResponseInterface $response, callable $logger): void
    {
        $path = preg_replace('/[0-9a-f]{8}-[0-9a-f-]{27}/i', '{id}', $request->getUri()->getPath());
        $operation = $request->getMethod() . ' ' . $path;
        if (isset(self::$warnedOperations[$operation])) {
            return;
        }
        self::$warnedOperations[$operation] = true;
        $sunset = $response->getHeaderLine('Sunset');
        $logger("TrustComponent: {$operation} is deprecated" . ($sunset !== '' ? " and will be switched off on {$sunset}" : '') . '. Update the TrustComponent SDK.');
    }
}
