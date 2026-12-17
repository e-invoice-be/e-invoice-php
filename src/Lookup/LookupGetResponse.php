<?php

declare(strict_types=1);

namespace EInvoiceAPI\Lookup;

use EInvoiceAPI\Core\Attributes\Required;
use EInvoiceAPI\Core\Concerns\SdkModel;
use EInvoiceAPI\Core\Contracts\BaseModel;
use EInvoiceAPI\Lookup\LookupGetResponse\BusinessCard;
use EInvoiceAPI\Lookup\LookupGetResponse\BusinessCard\Entity;
use EInvoiceAPI\Lookup\LookupGetResponse\DNSInfo;
use EInvoiceAPI\Lookup\LookupGetResponse\DNSInfo\DNSRecord;
use EInvoiceAPI\Lookup\LookupGetResponse\QueryMetadata;
use EInvoiceAPI\Lookup\LookupGetResponse\ServiceMetadata;
use EInvoiceAPI\Lookup\LookupGetResponse\ServiceMetadata\Endpoint;

/**
 * Response from a Peppol ID lookup operation.
 *
 * This model represents the complete result of validating and looking up a Peppol ID
 * in the Peppol network, including DNS information, service metadata, business card
 * details, and certificate information.
 *
 * Example:
 *     A successful lookup for a Peppol ID "0192:991825827" would return DNS information,
 *     service metadata with supported document types and processes, business card information
 *     with organization details, and certificate data.
 *
 * @phpstan-type LookupGetResponseShape = array{
 *   businessCard: BusinessCard,
 *   certificates: list<Certificate>,
 *   dnsInfo: DNSInfo,
 *   errors: list<string>,
 *   executionTimeMs: float,
 *   queryMetadata: QueryMetadata,
 *   serviceMetadata: ServiceMetadata,
 *   status: string,
 * }
 */
final class LookupGetResponse implements BaseModel
{
    /** @use SdkModel<LookupGetResponseShape> */
    use SdkModel;

    /**
     * Business card information for the Peppol participant.
     */
    #[Required]
    public BusinessCard $businessCard;

    /**
     * List of certificates found for the Peppol participant.
     *
     * @var list<Certificate> $certificates
     */
    #[Required(list: Certificate::class)]
    public array $certificates;

    /**
     * Information about the DNS lookup performed.
     */
    #[Required]
    public DNSInfo $dnsInfo;

    /**
     * List of error messages if any errors occurred during the lookup.
     *
     * @var list<string> $errors
     */
    #[Required(list: 'string')]
    public array $errors;

    /**
     * Total execution time of the lookup operation in milliseconds.
     */
    #[Required]
    public float $executionTimeMs;

    /**
     * Metadata about the query that was performed.
     */
    #[Required]
    public QueryMetadata $queryMetadata;

    /**
     * Service metadata information for the Peppol participant.
     */
    #[Required]
    public ServiceMetadata $serviceMetadata;

    /**
     * Overall status of the lookup: 'success' or 'error'.
     */
    #[Required]
    public string $status;

    /**
     * `new LookupGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LookupGetResponse::with(
     *   businessCard: ...,
     *   certificates: ...,
     *   dnsInfo: ...,
     *   errors: ...,
     *   executionTimeMs: ...,
     *   queryMetadata: ...,
     *   serviceMetadata: ...,
     *   status: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LookupGetResponse)
     *   ->withBusinessCard(...)
     *   ->withCertificates(...)
     *   ->withDNSInfo(...)
     *   ->withErrors(...)
     *   ->withExecutionTimeMs(...)
     *   ->withQueryMetadata(...)
     *   ->withServiceMetadata(...)
     *   ->withStatus(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BusinessCard|array{
     *   entities: list<Entity>,
     *   queryTimeMs: float,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * } $businessCard
     * @param list<Certificate|array{
     *   status: string,
     *   details?: array<string,mixed>|null,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * }> $certificates
     * @param DNSInfo|array{
     *   dnsRecords: list<DNSRecord>,
     *   smlHostname: string,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     *   lookupMethod?: string|null,
     *   smpHostname?: string|null,
     * } $dnsInfo
     * @param list<string> $errors
     * @param QueryMetadata|array{
     *   identifierScheme: string,
     *   identifierValue: string,
     *   smlDomain: string,
     *   timestamp: string,
     *   version: string,
     * } $queryMetadata
     * @param ServiceMetadata|array{
     *   endpoints: list<Endpoint>,
     *   queryTimeMs: float,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * } $serviceMetadata
     */
    public static function with(
        BusinessCard|array $businessCard,
        array $certificates,
        DNSInfo|array $dnsInfo,
        array $errors,
        float $executionTimeMs,
        QueryMetadata|array $queryMetadata,
        ServiceMetadata|array $serviceMetadata,
        string $status,
    ): self {
        $self = new self;

        $self['businessCard'] = $businessCard;
        $self['certificates'] = $certificates;
        $self['dnsInfo'] = $dnsInfo;
        $self['errors'] = $errors;
        $self['executionTimeMs'] = $executionTimeMs;
        $self['queryMetadata'] = $queryMetadata;
        $self['serviceMetadata'] = $serviceMetadata;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Business card information for the Peppol participant.
     *
     * @param BusinessCard|array{
     *   entities: list<Entity>,
     *   queryTimeMs: float,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * } $businessCard
     */
    public function withBusinessCard(BusinessCard|array $businessCard): self
    {
        $self = clone $this;
        $self['businessCard'] = $businessCard;

        return $self;
    }

    /**
     * List of certificates found for the Peppol participant.
     *
     * @param list<Certificate|array{
     *   status: string,
     *   details?: array<string,mixed>|null,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * }> $certificates
     */
    public function withCertificates(array $certificates): self
    {
        $self = clone $this;
        $self['certificates'] = $certificates;

        return $self;
    }

    /**
     * Information about the DNS lookup performed.
     *
     * @param DNSInfo|array{
     *   dnsRecords: list<DNSRecord>,
     *   smlHostname: string,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     *   lookupMethod?: string|null,
     *   smpHostname?: string|null,
     * } $dnsInfo
     */
    public function withDNSInfo(DNSInfo|array $dnsInfo): self
    {
        $self = clone $this;
        $self['dnsInfo'] = $dnsInfo;

        return $self;
    }

    /**
     * List of error messages if any errors occurred during the lookup.
     *
     * @param list<string> $errors
     */
    public function withErrors(array $errors): self
    {
        $self = clone $this;
        $self['errors'] = $errors;

        return $self;
    }

    /**
     * Total execution time of the lookup operation in milliseconds.
     */
    public function withExecutionTimeMs(float $executionTimeMs): self
    {
        $self = clone $this;
        $self['executionTimeMs'] = $executionTimeMs;

        return $self;
    }

    /**
     * Metadata about the query that was performed.
     *
     * @param QueryMetadata|array{
     *   identifierScheme: string,
     *   identifierValue: string,
     *   smlDomain: string,
     *   timestamp: string,
     *   version: string,
     * } $queryMetadata
     */
    public function withQueryMetadata(QueryMetadata|array $queryMetadata): self
    {
        $self = clone $this;
        $self['queryMetadata'] = $queryMetadata;

        return $self;
    }

    /**
     * Service metadata information for the Peppol participant.
     *
     * @param ServiceMetadata|array{
     *   endpoints: list<Endpoint>,
     *   queryTimeMs: float,
     *   status: string,
     *   error?: string|null,
     *   errorCode?: value-of<LookupErrorCode>|null,
     * } $serviceMetadata
     */
    public function withServiceMetadata(
        ServiceMetadata|array $serviceMetadata
    ): self {
        $self = clone $this;
        $self['serviceMetadata'] = $serviceMetadata;

        return $self;
    }

    /**
     * Overall status of the lookup: 'success' or 'error'.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
