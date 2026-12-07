<?php

declare(strict_types=1);

namespace App;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Mcp\Capability\Attribute\McpTool;

class CastleTools
{
    private Client $http;

    public function __construct()
    {
        $token = getenv('CASTLE_API_TOKEN') ?: '';
        $headers = ['Accept' => 'application/json'];

        if ($token !== '') {
            $headers['Authorization'] = "Bearer {$token}";
        }

        $this->http = new Client([
            'base_uri' => 'https://castle.xyz',
            'timeout'  => 10.0,
            'headers'  => $headers,
        ]);
    }

    #[McpTool(name: 'castle_get')]
    public function getResource(string $endpoint, array $query = []): string
    {
        try {
            $response = $this->http->get(ltrim($endpoint, '/'), [
                'query' => $query,
            ]);

            return (string) $response->getBody();
        } catch (GuzzleException $e) {
            return json_encode([
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

    #[McpTool(name: 'castle_post')]
    public function postResource(string $endpoint, array $payload = []): string
    {
        try {
            $response = $this->http->post(ltrim($endpoint, '/'), [
                'json' => $payload,
            ]);

            return (string) $response->getBody();
        } catch (GuzzleException $e) {
            return json_encode([
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
