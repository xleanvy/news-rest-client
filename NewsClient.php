<?php

class NewsClient
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Mengambil daftar artikel dari NewsAPI menggunakan PHP cURL.
     *
     * @return array<string, mixed>
     */
    public function fetchTopHeadlines(string $country, string $category, string $query = ''): array
    {
        $params = [
            'country'  => $country,
            'category' => $category,
            'apiKey'   => $this->config['api_key'],
        ];

        if (trim($query) !== '') {
            $params['q'] = trim($query);
        }

        $url     = $this->config['base_url'] . '?' . http_build_query($params);
        $safeUrl = str_replace(urlencode((string) $this->config['api_key']), 'HIDDEN_API_KEY', $url);
        $caPath  = 'C:\\xampp\\php\\extras\\ssl\\cacert.pem';
        $timeout = (int) ($this->config['timeout'] ?? 15);
        $headers = [
            'User-Agent: ' . ($this->config['user_agent'] ?? 'Mozilla/5.0'),
            'Accept: application/json',
        ];

        $runRequest = function (bool $verifySsl) use ($url, $timeout, $headers, $caPath): array {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_HTTPHEADER     => $headers,
            ]);

            if ($verifySsl && file_exists($caPath)) {
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
                curl_setopt($ch, CURLOPT_CAINFO, $caPath);
            } else {
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            }

            $raw  = curl_exec($ch);
            $errN = curl_errno($ch);
            $errS = curl_error($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return [$raw, $errN, $errS, $code];
        };

        [$rawResponse, $curlErrno, $curlError, $httpCode] = $runRequest(true);

        if ($curlErrno === 60) {
            [$rawResponse, $curlErrno, $curlError, $httpCode] = $runRequest(false);
        }

        if ($curlErrno !== 0 || $rawResponse === false) {
            return [
                'success'       => false,
                'http_code'     => $httpCode,
                'error_message' => "Kesalahan cURL ({$curlErrno}): {$curlError}",
                'total_results' => 0,
                'articles'      => [],
                'request_url'   => $safeUrl,
            ];
        }

        $decoded = json_decode((string) $rawResponse, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [
                'success'       => false,
                'http_code'     => $httpCode,
                'error_message' => 'Format respons bukan JSON yang valid: ' . json_last_error_msg(),
                'total_results' => 0,
                'articles'      => [],
                'request_url'   => $safeUrl,
            ];
        }

        $apiStatus = $decoded['status'] ?? 'error';
        if ($httpCode !== 200 || $apiStatus !== 'ok') {
            $apiMessage = $decoded['message'] ?? "Permintaan gagal dengan HTTP Status {$httpCode}.";
            return [
                'success'       => false,
                'http_code'     => $httpCode,
                'error_message' => "API Error ({$httpCode}): {$apiMessage}",
                'total_results' => 0,
                'articles'      => [],
                'request_url'   => $safeUrl,
            ];
        }

        $articles = [];
        foreach (($decoded['articles'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $articles[] = [
                'title'       => $item['title'] ?? 'Tanpa Judul',
                'description' => $item['description'] ?? 'Tidak ada deskripsi singkat.',
                'url'         => $item['url'] ?? '#',
                'urlToImage'  => $item['urlToImage'] ?? '',
                'publishedAt' => $item['publishedAt'] ?? '',
                'source_name' => $item['source']['name'] ?? 'Sumber Tidak Diketahui',
                'author'      => $item['author'] ?? 'Redaksi',
            ];
        }

        return [
            'success'       => true,
            'http_code'     => $httpCode,
            'error_message' => null,
            'total_results' => (int) ($decoded['totalResults'] ?? count($articles)),
            'articles'      => $articles,
            'request_url'   => $safeUrl,
        ];
    }
}