<?php

declare(strict_types=1);

namespace AqxLogistics;

use RuntimeException;

/**
 * Official zero-dependency PHP 8.1+ SDK for the AQX Logistics Public Quote API (v1)
 * and Streamable-HTTP Model Context Protocol (MCP) Server.
 *
 * Operator: Herbiflix LLC d/b/a AQX Logistics (D-U-N-S #138809753, NH SOS #1034712)
 * LAX Export Hub: 309 E Arbor Vitae St, Unit A, Inglewood, CA 90301, USA
 * Docs & OpenAPI: https://aqxlogistics.com/developers | https://aqxlogistics.com/openapi.json
 */
final class AqxClient
{
    private string $baseUrl;
    private int $timeoutSeconds;

    public function __construct(string $baseUrl = 'https://aqxlogistics.com', int $timeoutSeconds = 15)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeoutSeconds = $timeoutSeconds;
    }

    /**
     * Calculate an instant door-to-door consolidated air-cargo quote from LAX (90301)
     * to any of AQX's 22 supported international destinations.
     *
     * @param string     $country  ISO-2 country code or slug (e.g. 'SA', 'AE', 'GB', 'DE', 'CA', 'AU', 'NZ', 'BD')
     * @param float      $weightKg Actual parcel weight in kilograms
     * @param float|null $lengthCm Optional carton length in cm (volumetric = L*W*H / 5000)
     * @param float|null $widthCm  Optional carton width in cm
     * @param float|null $heightCm Optional carton height in cm
     * @return array<string, mixed>
     */
    public function getQuote(
        string $country,
        float $weightKg,
        ?float $lengthCm = null,
        ?float $widthCm = null,
        ?float $heightCm = null
    ): array {
        $query = [
            'country' => $country,
            'weightKg' => $weightKg,
        ];
        if ($lengthCm !== null && $widthCm !== null && $heightCm !== null) {
            $query['lengthCm'] = $lengthCm;
            $query['widthCm'] = $widthCm;
            $query['heightCm'] = $heightCm;
        }

        return $this->request('GET', '/api/v1/public/quote?' . http_build_query($query));
    }

    /**
     * Fetch multiple quotes in a single batch HTTP request.
     *
     * @param array<int, array<string, mixed>> $shipments
     * @return array<string, mixed>
     */
    public function getBatchQuotes(array $shipments): array
    {
        return $this->request('POST', '/api/v1/public/quote/batch', ['quotes' => $shipments]);
    }

    /**
     * List all active LAX international air-cargo corridors and published 8.0+ kg tiers.
     *
     * @return array<string, mixed>
     */
    public function listCorridors(): array
    {
        return $this->request('GET', '/api/public/quote?mode=corridors');
    }

    /**
     * Invoke an AQX Streamable-HTTP MCP tool (JSON-RPC 2.0, protocolVersion 2025-03-26).
     * Supported tools: calculate_shipping_rate, list_corridor_rates, check_us_store_forwarding, track_shipment.
     *
     * @param string               $toolName
     * @param array<string, mixed> $arguments
     * @return array<string, mixed>
     */
    public function callMcpTool(string $toolName, array $arguments = []): array
    {
        $payload = [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => [
                'name' => $toolName,
                'arguments' => $arguments,
            ],
        ];

        return $this->request('POST', '/api/mcp', $payload);
    }

    /**
     * @param string                    $method
     * @param string                    $path
     * @param array<string, mixed>|null $jsonBody
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, ?array $jsonBody = null): array
    {
        $ch = curl_init($this->baseUrl . $path);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL session.');
        }

        $headers = [
            'Accept: application/json',
            'User-Agent: aqxlogistics-php/1.0.0 (+https://aqxlogistics.com/developers)',
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeoutSeconds);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($jsonBody !== null) {
            $encoded = json_encode($jsonBody, JSON_THROW_ON_ERROR);
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encoded);
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException('AQX API cURL transport error: ' . $err);
        }

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode((string) $raw, true, 512, JSON_THROW_ON_ERROR);
        if ($httpCode >= 400) {
            $msg = $decoded['error']['message'] ?? ('HTTP ' . $httpCode);
            throw new RuntimeException('AQX API error: ' . (string) $msg, $httpCode);
        }

        return $decoded;
    }
}
