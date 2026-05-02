<?php
require_once __DIR__ . '/../../lib/auth.php';
require_role(['admin', 'engineer']);

$activeProjects = (int)$pdo->query("SELECT COUNT(*) c FROM projects WHERE status IN ('active','planned','delayed')")->fetch()['c'];
$avgProgress = (float)$pdo->query('SELECT IFNULL(ROUND(AVG(progress_percent),2),0) a FROM progress_updates')->fetch()['a'];
$materialAlerts = (int)$pdo->query('SELECT COUNT(*) c FROM materials WHERE (quantity_total - quantity_used) <= shortage_threshold')->fetch()['c'];
$delayAlerts = (int)$pdo->query("SELECT COUNT(*) c FROM projects WHERE status='delayed' OR (end_date < CURDATE() AND status <> 'completed')")->fetch()['c'];

header('Content-Type: application/json');
echo json_encode([
    'active_projects' => $activeProjects,
    'avg_progress' => $avgProgress,
    'material_alerts' => $materialAlerts,
    'delay_alerts' => $delayAlerts,
]);
