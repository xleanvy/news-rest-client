<?php
// File: system-test.php (White-Box Manual Testing)
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/NewsClient.php';

echo "=== HASIL WHITE-BOX MANUAL TESTING ===\n\n";

// WB_API_001: Jalur eksekusi normal dengan API Key valid
echo "Running WB_API_001 (Valid API Key & Response Structure)...\n";
try {
    $result = getNews($config['api_key'], 'us', 'technology');
    if (($result['status'] ?? '') === 'ok' && isset($result['articles']) && is_array($result['articles'])) {
        echo "PASS: WB_API_001 - Fungsi getNews() mengembalikan status 'ok' dengan " . count($result['articles']) . " artikel.\n\n";
    } else {
        echo "FAIL: WB_API_001 - Struktur data articles tidak sesuai.\n\n";
    }
} catch (Throwable $e) {
    echo "FAIL: WB_API_001 - Terjadi exception tak terduga: " . $e->getMessage() . "\n\n";
}

// WB_API_002: Jalur exception handling saat API Key salah
echo "Running WB_API_002 (Exception Handling Path - Invalid API Key)...\n";
try {
    getNews('INVALID_KEY', 'us', 'technology');
    echo "FAIL: WB_API_002 - Exception tidak dilempar untuk API Key yang salah.\n\n";
} catch (Throwable $e) {
    $msg = strtolower($e->getMessage());
    if (str_contains($msg, 'apikey') || str_contains($msg, 'invalid')) {
        echo "PASS: WB_API_002 - Exception tertangkap dengan pesan sesuai: " . $e->getMessage() . "\n\n";
    } else {
        echo "FAIL: WB_API_002 - Pesan error tidak sesuai: " . $e->getMessage() . "\n\n";
    }
}

// WB_API_003: Jalur percabangan validasi saat API Key kosong
echo "Running WB_API_003 (Branch Path - Empty API Key Validation)...\n";
try {
    getNews('', 'us', 'technology');
    echo "FAIL: WB_API_003 - Validasi API Key kosong tidak memicu exception.\n\n";
} catch (InvalidArgumentException $e) {
    echo "PASS: WB_API_003 - InvalidArgumentException tertangkap: " . $e->getMessage() . "\n\n";
} catch (Throwable $e) {
    echo "FAIL: WB_API_003 - Tipe exception salah: " . $e->getMessage() . "\n\n";
}