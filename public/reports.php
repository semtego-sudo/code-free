<?php
require_once __DIR__ . '/../lib/auth.php';
require_role(['admin', 'engineer']);

$statusReport = $pdo->query("SELECT p.name, p.status, MAX(u.progress_percent) AS latest_progress
FROM projects p LEFT JOIN progress_updates u ON p.id=u.project_id
GROUP BY p.id ORDER BY p.name")->fetchAll();

$resourceReport = $pdo->query("SELECT p.name project_name, m.material_name, m.quantity_total, m.quantity_used,
(m.quantity_total - m.quantity_used) remaining FROM materials m JOIN projects p ON p.id=m.project_id ORDER BY p.name")->fetchAll();

$performanceReport = $pdo->query("SELECT p.name, COUNT(DISTINCT d.id) daily_entries, COUNT(DISTINCT u.id) progress_entries
FROM projects p
LEFT JOIN daily_logs d ON d.project_id=p.id
LEFT JOIN progress_updates u ON u.project_id=p.id
GROUP BY p.id ORDER BY p.name")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><h3>Reports</h3><a href="javascript:history.back()" class="btn btn-secondary btn-sm">Back</a>
<h5 class="mt-4">Project Status Report</h5><table class="table table-bordered"><tr><th>Project</th><th>Status</th><th>Latest Progress %</th></tr><?php foreach($statusReport as $r): ?><tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['status']) ?></td><td><?= $r['latest_progress'] ?? 0 ?></td></tr><?php endforeach; ?></table>
<h5>Resource Usage Report</h5><table class="table table-bordered"><tr><th>Project</th><th>Material</th><th>Total</th><th>Used</th><th>Remaining</th></tr><?php foreach($resourceReport as $r): ?><tr><td><?= htmlspecialchars($r['project_name']) ?></td><td><?= htmlspecialchars($r['material_name']) ?></td><td><?= $r['quantity_total'] ?></td><td><?= $r['quantity_used'] ?></td><td><?= $r['remaining'] ?></td></tr><?php endforeach; ?></table>
<h5>Performance Analysis</h5><table class="table table-bordered"><tr><th>Project</th><th>Daily Logs</th><th>Progress Updates</th></tr><?php foreach($performanceReport as $r): ?><tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['daily_entries'] ?></td><td><?= $r['progress_entries'] ?></td></tr><?php endforeach; ?></table>
</div></body></html>
