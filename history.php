<?php
ob_start();
error_reporting(0);
ini_set('display_errors', '0');

require_once 'config.php';

ob_end_clean(); // discard any warning output before JSON

header('Content-Type: application/json; charset=utf-8');

try {
    $db     = getDB();
    $action = $_GET['action'] ?? 'list';

    if ($action === 'list') {
        $stmt = $db->query("
            SELECT id, url, page_title, overall_score, load_time_ms,
                   word_count, total_images, analyzed_at
            FROM seo_analyses
            ORDER BY analyzed_at DESC
            LIMIT " . (int)MAX_HISTORY_ROWS
        );
        $rows = $stmt->fetchAll();

        // Make sure no nulls break the JS
        $rows = array_map(function($row) {
            $row['page_title']    = (string)($row['page_title'] ?? '');
            $row['overall_score'] = (int)($row['overall_score'] ?? 0);
            $row['load_time_ms']  = (int)($row['load_time_ms']  ?? 0);
            $row['word_count']    = (int)($row['word_count']    ?? 0);
            return $row;
        }, $rows);

        echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    } elseif ($action === 'get' && isset($_GET['id'])) {
        $id   = (int)$_GET['id'];
        $stmt = $db->prepare("SELECT * FROM seo_analyses WHERE id = ?");
        $stmt->execute([$id]);
        $row  = $stmt->fetch();
        if ($row) {
            $row['issues_json']   = json_decode($row['issues_json'],   true) ?: [];
            $row['keywords_json'] = json_decode($row['keywords_json'], true) ?: [];
            echo json_encode(['success' => true, 'data' => $row]);
        } else {
            echo json_encode(['error' => 'Record not found.']);
        }

    } elseif ($action === 'delete' && isset($_GET['id'])) {
        $id   = (int)$_GET['id'];
        $stmt = $db->prepare("DELETE FROM seo_analyses WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);

    } elseif ($action === 'stats') {
        $total = (int)$db->query("SELECT COUNT(*) FROM seo_analyses")->fetchColumn();
        $avg_s = $total > 0 ? round((float)$db->query("SELECT AVG(overall_score) FROM seo_analyses")->fetchColumn(), 1) : 0;
        $avg_l = $total > 0 ? round((float)$db->query("SELECT AVG(load_time_ms)  FROM seo_analyses")->fetchColumn(), 0) : 0;
        $https = $total > 0 ? round((float)$db->query("SELECT AVG(https_enabled)*100 FROM seo_analyses")->fetchColumn(), 1) : 0;

        echo json_encode([
            'success' => true,
            'data'    => [
                'total_analyses' => $total,
                'avg_score'      => $avg_s,
                'avg_load_time'  => $avg_l,
                'https_percent'  => $https,
            ]
        ]);
    } else {
        echo json_encode(['error' => 'Unknown action.']);
    }

} catch (Throwable $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
