<?php

namespace TrustComponent\Exception;

/**
 * No usable response arrived: timeout, DNS, connection refused, TLS failure, or an answer that is not one of the API
 * (e.g. the page of a proxy). The original error is getPrevious().
 */
class ConnectionException extends TrustComponentException
{
}
