<?php

namespace Tests\Services\Documents;

use EInvoiceAPI\Core\Exceptions\APIStatusException;
use EInvoiceAPI\Core\Exceptions\RateLimitException;
use EInvoiceAPI\Documents\DocumentResponse;
use EInvoiceAPI\Documents\Ubl\UblGetResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\Services\ServiceTestCase;

/**
 * @internal
 */
final class UblTest extends ServiceTestCase
{
    #[Test]
    public function testCreateFromUbl(): void
    {
        $this->http->queueJson([
            'id' => 'doc_123',
            'created_at' => '2024-01-15T10:30:00Z',
        ], 201);

        $result = $this->client->documents->ubl->createFromUbl(
            file: 'file',
            requestOptions: $this->options()
        );

        $this->assertUploadRequest('/api/documents/ubl');
        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DocumentResponse::class, $result);
        $this->assertSame('doc_123', $result->id);
    }

    #[Test]
    public function testCreateFromUblWithOptionalParams(): void
    {
        $this->http->queueJson([
            'id' => 'doc_123',
            'created_at' => '2024-01-15T10:30:00Z',
            'state' => 'DRAFT',
            'invoice_id' => 'INV-2024-001',
        ], 201);

        $result = $this->client->documents->ubl->createFromUbl(
            file: 'file',
            requestOptions: $this->options()
        );

        $this->assertUploadRequest('/api/documents/ubl');
        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DocumentResponse::class, $result);
        $this->assertSame('DRAFT', $result->state);
        $this->assertSame('INV-2024-001', $result->invoiceID);
    }

    #[Test]
    public function testGet(): void
    {
        $this->http->queueJson([
            'id' => 'document_id',
            'file_name' => 'invoice.xml',
            'file_hash' => 'abc123',
            'file_size' => 4096,
            'receiver_peppol_id' => '0123456789',
            'receiver_peppol_scheme' => '0208',
            'signed_url' => 'https://example.com/invoice.xml',
            'validated_at' => '2024-01-15T10:30:00Z',
        ]);

        $result = $this->client->documents->ubl->get(
            'document_id',
            requestOptions: $this->options()
        );

        $this->assertRequest('GET', '/api/documents/document_id/ubl');
        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UblGetResponse::class, $result);
        $this->assertSame('document_id', $result->id);
        $this->assertSame('invoice.xml', $result->fileName);
        $this->assertSame(4096, $result->fileSize);
        $this->assertSame('0123456789', $result->receiverPeppolID);
        $this->assertSame('https://example.com/invoice.xml', $result->signedURL);
        $this->assertSame(
            '2024-01-15T10:30:00+00:00',
            $result->validatedAt?->format(DATE_ATOM)
        );
    }

    #[Test]
    public function testCreateFromAnInvalidUblThrowsUnsupportedMediaType(): void
    {
        // The 415 of `POST /api/documents/ubl` is an `ErrorResponse`.
        $this->http->queueJson(['detail' => 'UBL file is not valid or empty'], 415);

        try {
            $this->client->documents->ubl->createFromUbl(
                file: 'file',
                requestOptions: $this->options()
            );
            $this->fail('The client did not throw.');
        } catch (APIStatusException $e) {
            // The client has no dedicated exception class for a 415.
            $this->assertSame(APIStatusException::class, $e::class);
            $this->assertSame(415, $e->status);
            $this->assertSame(['detail' => 'UBL file is not valid or empty'], $e->body);
        }

        $this->assertUploadRequest('/api/documents/ubl');
    }

    #[Test]
    public function testCreateFromUblThrowsRateLimit(): void
    {
        // The 429 of `POST /api/documents/ubl` is an `ErrorResponse`.
        $this->http->queueJson(['detail' => 'Rate limit exceeded'], 429);

        try {
            $this->client->documents->ubl->createFromUbl(
                file: 'file',
                requestOptions: $this->options()->withMaxRetries(0),
            );
            $this->fail('The client did not throw.');
        } catch (RateLimitException $e) {
            $this->assertSame(429, $e->status);
            $this->assertSame(['detail' => 'Rate limit exceeded'], $e->body);
        }

        $this->assertUploadRequest('/api/documents/ubl');
    }
}
