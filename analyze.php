<?php
// ── Suppress PHP warnings/notices so they don't corrupt JSON ──
ob_start();
error_reporting(0);
ini_set('display_errors', '0');

require_once 'config.php';
require_once 'analyzer.php';

ob_end_clean(); // discard any warning output before JSON

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$url = trim($_POST['url'] ?? '');

if (empty($url)) {
    echo json_encode(['error' => 'URL is required.']);
    exit;
}

// Auto-add https:// if missing
if (!preg_match('/^https?:\/\//i', $url)) {
    $url = 'https://' . $url;
}

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    echo json_encode(['error' => 'Please enter a valid URL.']);
    exit;
}

try {
    $analyzer = new SEOAnalyzer($url);
    $result   = $analyzer->analyze();

    if (isset($result['error'])) {
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    // Ensure all string fields are never null
    $stringFields = ['page_title','meta_description','meta_keywords','canonical_url',
                     'robots_meta','viewport_meta','og_title','og_description','og_image'];
    foreach ($stringFields as $f) {
        $result[$f] = (string)($result[$f] ?? '');
    }

    // Save to DB
    $id = $analyzer->saveToDatabase($result);
    $result['id'] = $id;

    echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['error' => 'Analysis failed: ' . $e->getMessage()]);
}
