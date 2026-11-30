<?php

namespace TrustComponent;

final class TrustComponentBuilder
{
    private string $host = 'https://api.trustcomponent.com';
    private float $connectTimeout = 3.0;
    private float $timeout = 30.0;
    private ?string $proxy = null;
    private int $maxRetries = 2;
    private bool $deprecationWarnings = true;
    private ?string $integration = null;
    /** @var callable(string): void */
    private $logger;
    private $handler = null;

    public function __construct(private readonly string $apiKey)
    {
        $this->logger = static fn (string $message) => error_log($message);
    }

    /** Another API host, e.g. a local stack for tests. */
    public function host(string $host): self { $this->host = $host; return $this; }

    /** Time to open the connection. */
    public function connectTimeout(float $seconds): self { $this->connectTimeout = $seconds; return $this; }

    /** Time for one attempt, from sending until the whole answer arrived. */
    public function timeout(float $seconds): self { $this->timeout = $seconds; return $this; }

    /** HTTP proxy, e.g. `http://proxy.example.com:3128`. */
    public function proxy(string $proxy): self { $this->proxy = $proxy; return $this; }

    /** Retries after 429 with Retry-After, 502/503/504 and lost connections. 0 switches retries off. */
    public function maxRetries(int $maxRetries): self { $this->maxRetries = max(0, $maxRetries); return $this; }

    /** Logs a warning once per deprecated operation; off for quiet logs. */
    public function deprecationWarnings(bool $enabled): self { $this->deprecationWarnings = $enabled; return $this; }

    /** Name and version of the plugin or application built on the SDK, e.g. `wordpress-plugin/1.2.0`. */
    public function integration(string $integration): self { $this->integration = $integration; return $this; }

    /** @param callable(string): void $logger */
    public function logger(callable $logger): self { $this->logger = $logger; return $this; }

    /** A Guzzle handler, for tests with a MockHandler. */
    public function handler(callable $handler): self { $this->handler = $handler; return $this; }

    public function build(): TrustComponent
    {
        if ($this->integration !== null && preg_match('#^[a-z0-9][a-z0-9._-]{0,49}/\S{1,32}$#D', $this->integration) !== 1) {
            throw new \InvalidArgumentException('integration must look like name/version, e.g. my-plugin/1.2.0');
        }
        return new TrustComponent($this->apiKey, $this);
    }

    /** @internal */
    public function hostValue(): string { return $this->host; }
    /** @internal */
    public function connectTimeoutValue(): float { return $this->connectTimeout; }
    /** @internal */
    public function timeoutValue(): float { return $this->timeout; }
    /** @internal */
    public function proxyValue(): ?string { return $this->proxy; }
    /** @internal */
    public function maxRetriesValue(): int { return $this->maxRetries; }
    /** @internal */
    public function deprecationWarningsEnabled(): bool { return $this->deprecationWarnings; }
    /** @internal */
    public function integrationName(): ?string { return $this->integration; }
    /** @internal */
    public function loggerValue(): callable { return $this->logger; }
    /** @internal */
    public function handlerValue(): ?callable { return $this->handler; }
}
