<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../NewsClient.php';

class NewsApiTest extends TestCase
{
    private array $config;

    protected function setUp(): void
    {
        $this->config = require __DIR__ . '/../config.php';
    }

    public function testGetNewsWithValidApiKeyReturnsOkStatus(): void
    {
        $response = getNews($this->config['api_key'], 'us', 'technology');

        $this->assertIsArray($response);
        $this->assertSame('ok', $response['status'] ?? null);
        $this->assertArrayHasKey('articles', $response);
        $this->assertIsArray($response['articles']);
    }

    public function testGetNewsThrowsExceptionWhenApiKeyIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('API Key tidak boleh kosong.');

        getNews('', 'us', 'technology');
    }

    public function testGetNewsThrowsExceptionWhenApiKeyIsInvalid(): void
    {
        $this->expectException(RuntimeException::class);

        getNews('INVALID_KEY', 'us', 'technology');
    }

    public function testNewsClientFetchTopHeadlinesSuccess(): void
    {
        $client = new NewsClient($this->config);
        $result = $client->fetchTopHeadlines('us', 'technology');

        $this->assertTrue($result['success'] ?? false);
        $this->assertSame(200, $result['http_code'] ?? null);
        $this->assertIsArray($result['articles'] ?? null);
    }
}