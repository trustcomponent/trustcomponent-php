<?php

namespace TrustComponent\Exception;

/** Every error the SDK raises. `status` is the HTTP status (0 when no response arrived), `code` the stable reason of the API. */
class TrustComponentException extends \RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $status,
        public readonly ?string $errorCode,
        public readonly ?string $detail,
        public readonly ?int $retryAfterSeconds = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $status, $previous);
    }

    /** @param array<string, mixed>|null $problem */
    public static function of(int $status, ?array $problem, ?int $retryAfterSeconds): self
    {
        $code = isset($problem['code']) && is_string($problem['code']) ? $problem['code'] : null;
        $detail = isset($problem['detail']) && is_string($problem['detail']) ? $problem['detail'] : null;
        $message = $status === 407 ? 'The proxy answered 407 Proxy Authentication Required: check the proxy credentials' : "TrustComponent API answered {$status}" . ($code ? " ({$code})" : '') . ($detail ? ": {$detail}" : '');
        if ($status === 410 && $code === 'operation_retired') {
            return new OperationRetiredException("{$message}. Update the TrustComponent SDK.", $status, $code, $detail);
        }
        $class = match (true) {
            $status === 400, $status === 422 => InvalidRequestException::class,
            $status === 401 => AuthenticationException::class,
            $status === 402 => PaymentRequiredException::class,
            $status === 403 => PermissionException::class,
            $status === 404 => NotFoundException::class,
            $status === 409, $status === 412 => ConflictException::class,
            $status === 423 => LockedException::class,
            $status === 410 => GoneException::class,
            $status === 429 => RateLimitException::class,
            $status >= 500 => ServerException::class,
            default => self::class,
        };
        return new $class($message, $status, $code, $detail, $retryAfterSeconds);
    }
}
