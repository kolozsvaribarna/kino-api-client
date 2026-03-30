<?php

namespace App\Http;

class ApiClient
{
    private string $baseUrl;
    private string $cookieFile;
    private string $logFile;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->baseUrl = rtrim($config['api_base_url'], '/');
        $this->logFile = $config['log_file'];
        $this->cookieFile = $config['cookie_dir'] . 'cookies_' . session_id() . '.txt';
    }

    /* ── Public HTTP methods ── */

    public function get(string $endpoint): array
    {
        return $this->request('GET', $endpoint);
    }

    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, $data);
    }

    public function put(string $endpoint, array $data = []): array
    {
        return $this->request('PUT', $endpoint, $data);
    }

    public function patch(string $endpoint, array $data = []): array
    {
        return $this->request('PATCH', $endpoint, $data);
    }

    public function delete(string $endpoint): array
    {
        return $this->request('DELETE', $endpoint);
    }

    /* ── Core request ── */

    private function request(string $method, string $endpoint, ?array $data = null): array
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
        $start = microtime(true);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT => 10,
        ]);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $duration = round((microtime(true) - $start) * 1000, 1);
        curl_close($ch);

        // Log the request
        $this->log($method, $url, $httpCode, $duration, $error);

        if ($error) {
            return ['code' => 0, 'data' => ['error' => "cURL error: $error"]];
        }

        $decoded = json_decode($response, true);
        return $decoded ?: ['code' => $httpCode, 'data' => []];
    }

    /* ── Logging ── */

    private function log(string $method, string $url, int $code, float $ms, string $error = ''): void
    {
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $line = sprintf(
            "[%s] %s %s → %d (%sms)%s\n",
            date('Y-m-d H:i:s'),
            $method,
            $url,
            $code,
            $ms,
            $error ? " ERROR: $error" : ''
        );

        file_put_contents($this->logFile, $line, FILE_APPEND);
    }
}
