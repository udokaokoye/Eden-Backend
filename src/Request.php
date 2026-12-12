<?php

declare(strict_types=1);

namespace App;

class Request
{
    private string $method;
    private string $uri;
    private array $headers;
    private array $query;
    private ?array $body;
    private array $params = [];
    private ?array $user = null;

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $this->uri = rtrim($this->uri, '/') ?: '/';
        $this->headers = $this->parseHeaders();
        $this->query = $_GET;
        $this->body = $this->parseBody();
    }

    private function parseHeaders(): array
    {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace('_', '-', strtolower(substr($key, 5)));
                $headers[$name] = $value;
            }
        }
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['content-type'] = $_SERVER['CONTENT_TYPE'];
        }
        return $headers;
    }

    private function parseBody(): ?array
    {
        $raw = file_get_contents('php://input');
        if ($raw === '' || $raw === false) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    public function getMethod(): string { return $this->method; }
    public function getUri(): string { return $this->uri; }
    public function getHeader(string $name): ?string { return $this->headers[strtolower($name)] ?? null; }
    public function getQuery(string $key, mixed $default = null): mixed { return $this->query[$key] ?? $default; }
    public function getBody(): ?array { return $this->body; }
    public function getParam(string $key): ?string { return $this->params[$key] ?? null; }
    public function setParam(string $key, string $value): void { $this->params[$key] = $value; }
    public function getUser(): ?array { return $this->user; }
    public function setUser(array $user): void { $this->user = $user; }
}
