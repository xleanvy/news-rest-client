<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    die('File <code>config.php</code> belum ditemukan. Salin dari <code>config.example.php</code> lalu isi API Key.');
}

$config = require $configPath;
require_once __DIR__ . '/NewsClient.php';

$allowedCountries = [
    'us' => 'United States (us)',
    'gb' => 'United Kingdom (gb)',
    'id' => 'Indonesia (id)',
    'au' => 'Australia (au)',
];

$allowedCategories = [
    'technology' => 'Technology',
    'business'   => 'Business',
    'science'    => 'Science',
    'health'     => 'Health',
    'sports'     => 'Sports',
];

$country  = $_GET['country'] ?? ($config['default_country'] ?? 'us');
$category = $_GET['category'] ?? ($config['default_category'] ?? 'technology');
$query    = $_GET['q'] ?? '';

if (!array_key_exists($country, $allowedCountries)) {
    $country = 'us';
}
if (!array_key_exists($category, $allowedCategories)) {
    $category = 'technology';
}

$client = new NewsClient($config);
$result = $client->fetchTopHeadlines($country, $category, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsAPI REST Client - Tugas 7 PPL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">NewsAPI REST Client (PHP cURL)</span>
        <span class="text-light small">Anggi Putri Lestari | 2413030075 - 3B</span>
    </div>
</nav>

<main class="container pb-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="country" class="form-label">Country</label>
                    <select id="country" name="country" class="form-select">
                        <?php foreach ($allowedCountries as $code => $label): ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?= $country === $code ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-select">
                        <?php foreach ($allowedCategories as $catKey => $catLabel): ?>
                            <option value="<?= htmlspecialchars($catKey) ?>" <?= $category === $catKey ? 'selected' : '' ?>>
                                <?= htmlspecialchars($catLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="q" class="form-label">Kata Kunci (Opsional)</label>
                    <input type="text" id="q" name="q" class="form-control"
                           value="<?= htmlspecialchars($query) ?>" placeholder="Contoh: security, AI, chip">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Muat Berita</button>
                </div>
            </form>
            <div class="mt-3 small text-muted">
                <strong>Endpoint:</strong> <code><?= htmlspecialchars((string) $result['request_url']) ?></code> |
                <strong>HTTP Status:</strong> <span class="badge bg-secondary"><?= (int) $result['http_code'] ?></span>
            </div>
        </div>
    </div>

    <?php if (!$result['success']): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Gagal memuat data:</strong> <?= htmlspecialchars((string) ($result['error_message'] ?? 'Terjadi kesalahan.')) ?>
        </div>
    <?php elseif (empty($result['articles'])): ?>
        <div class="alert alert-warning" role="alert">
            Tidak ada artikel yang ditemukan untuk parameter tersebut.
        </div>
    <?php else: ?>
        <p class="text-muted mb-3">
            Menampilkan <strong><?= count($result['articles']) ?></strong> artikel (Total hasil API: <?= (int) $result['total_results'] ?>).
        </p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($result['articles'] as $article): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($article['urlToImage']) && filter_var($article['urlToImage'], FILTER_VALIDATE_URL)): ?>
                            <img src="<?= htmlspecialchars($article['urlToImage']) ?>"
                                 class="card-img-top" alt="<?= htmlspecialchars($article['title']) ?>"
                                 style="height: 180px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="small text-primary fw-semibold mb-1">
                                <?= htmlspecialchars($article['source_name']) ?>
                            </div>
                            <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
                            <p class="card-text text-secondary small flex-grow-1">
                                <?= htmlspecialchars($article['description']) ?>
                            </p>
                            <a href="<?= htmlspecialchars($article['url']) ?>" target="_blank" rel="noopener noreferrer"
                               class="btn btn-outline-primary btn-sm mt-2">
                                Baca Selengkapnya
                            </a>
                        </div>
                        <div class="card-footer bg-transparent small text-muted">
                            Penulis: <?= htmlspecialchars($article['author']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>