<?php

declare(strict_types=1);

namespace EInvoiceAPI\Lookup;

/**
 * Why one part of a Peppol id lookup failed.
 *
 * A lookup response carries only this code and a fixed message, never the text of an exception nor an SMP's response body.
 */
enum LookupErrorCode: string
{
    case DNS_NOT_FOUND = 'dns_not_found';

    case DNS_ERROR = 'dns_error';

    case TIMEOUT = 'timeout';

    case CONNECT_ERROR = 'connect_error';

    case TLS_ERROR = 'tls_error';

    case BLOCKED_DESTINATION = 'blocked_destination';

    case HTTP_ERROR = 'http_error';

    case PARSE_ERROR = 'parse_error';

    case SMP_ERROR = 'smp_error';

    case CERTIFICATE_ERROR = 'certificate_error';

    case INTERNAL_ERROR = 'internal_error';
}
