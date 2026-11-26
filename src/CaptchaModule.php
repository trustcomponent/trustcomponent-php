<?php

namespace TrustComponent;

use TrustComponent\Exception\VerificationTokenInvalidException;
use TrustComponent\Generated\Model\CaptchaVerificationResult;
use TrustComponent\Generated\Modules\CaptchaModuleBase;

class CaptchaModule extends CaptchaModuleBase
{
    /**
     * Returns the result of the verification behind a widget token, the one call a form handler needs.
     * When the widget could not reach TrustCaptcha (`clientFailover` in the token), the public gateway decides
     * whether the visitor may pass.
     */
    public function getVerificationResult(string $verificationToken): CaptchaVerificationResult
    {
        [$verificationId, $clientFailover] = self::parseVerificationToken($verificationToken);
        return $this->verifications()->getResult($verificationId, $clientFailover ? true : null);
    }

    /** @return array{0: string, 1: bool} */
    public static function parseVerificationToken(string $verificationToken): array
    {
        $decoded = base64_decode(trim($verificationToken), true);
        $token = $decoded === false ? null : json_decode($decoded, true);
        if (!is_array($token) || !isset($token['verificationId']) || !is_string($token['verificationId']) || $token['verificationId'] === '') {
            throw new VerificationTokenInvalidException('The verification token is not a TrustCaptcha token', 0, 'verification_token_invalid', null);
        }
        return [$token['verificationId'], ($token['clientFailover'] ?? false) === true];
    }
}
