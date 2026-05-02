<?php
require_once __DIR__ . '/../../lib/auth.php';
require_role(['engineer', 'admin']);
$projects = $pdo->query("SELECT id,name FROM projects WHERE status IN ('planned','active','delayed') ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_progress'])) {
        $stmt = $pdo->prepare('INSERT INTO progress_updates(project_id, engineer_id, progress_percent, notes, update_date) VALUES(?,?,?,?,CURDATE())');
        $stmt->execute([$_POST['project_id'], current_user()['id'], $_POST['progress_percent'], $_POST['notes']]);
    } elseif (isset($_POST['add_log'])) {
        $stmt = $pdo->prepare('INSERT INTO daily_logs(project_id, engineer_id, activity_date, description, issues) VALUES(?,?,CURDATE(),?,?)');
        $stmt->execute([$_POST['project_id'], current_user()['id'], $_POST['description'], $_POST['issues']]);
    } elseif (isset($_POST['add_material'])) {
        $stmt = $pdo->prepare('INSERT INTO materials(project_id, material_name, unit, quantity_total, quantity_used, shortage_threshold) VALUES(?,?,?,?,?,?)');
        $stmt->execute([$_POST['project_id'], $_POST['material_name'], $_POST['unit'], $_POST['quantity_total'], $_POST['quantity_used'], $_POST['shortage_threshold']]);
    } elseif (isset($_POST['upload_file']) && isset($_FILES['site_file'])) {
        if ($_FILES['site_file']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['site_file']['name'], PATHINFO_EXTENSION);
            $safe = uniqid('upload_', true) . ($ext ? '.' . $ext : '');
            $dest = __DIR__ . '/../../assets/uploads/' . $safe;
            if (move_uploaded_file($_FILES['site_file']['tmp_name'], $dest)) {
                $stmt = $pdo->prepare('INSERT INTO uploads(project_id, engineer_id, file_path, file_type, caption) VALUES(?,?,?,?,?)');
                $stmt->execute([$_POST['project_id'], current_user()['id'], '/assets/uploads/' . $safe, $_FILES['site_file']['type'] ?? '', $_POST['caption'] ?? '']);
            }
        }
    }
    header('Location: /public/engineer/dashboard.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Engineer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><div class="d-flex justify-content-between"><h3>Engineer Dashboard</h3><a href="/public/logout.php" class="btn btn-outline-danger">Logout</a></div>
<div id="rt" class="alert alert-info mt-3">Loading real-time summary...</div>
<div class="row"><div class="col-md-4"><h6>Update Progress</h6><form method="post"><input type="hidden" name="add_progress" value="1"><?php include __DIR__ . '/project_select.php'; ?><input class="form-control my-2" type="number" step="0.01" name="progress_percent" placeholder="Progress %" required><textarea class="form-control my-2" name="notes" placeholder="Notes"></textarea><button class="btn btn-primary">Save Progress</button></form></div>
<div class="col-md-4"><h6>Daily Activity</h6><form method="post"><input type="hidden" name="add_log" value="1"><?php include __DIR__ . '/project_select.php'; ?><textarea class="form-control my-2" name="description" placeholder="Work done" required></textarea><textarea class="form-control my-2" name="issues" placeholder="Issues"></textarea><button class="btn btn-success">Save Log</button></form></div>
<div class="col-md-4"><h6>Materials</h6><form method="post"><input type="hidden" name="add_material" value="1"><?php include __DIR__ . '/project_select.php'; ?><input class="form-control my-2" name="material_name" placeholder="Material" required><input class="form-control my-2" name="unit" placeholder="Unit (kg, bags)" required><input class="form-control my-2" type="number" step="0.01" name="quantity_total" placeholder="Total" required><input class="form-control my-2" type="number" step="0.01" name="quantity_used" placeholder="Used" required><input class="form-control my-2" type="number" step="0.01" name="shortage_threshold" placeholder="Shortage Threshold" required><button class="btn btn-warning">Save Material</button></form></div></div>
<div class="row mt-3"><div class="col-md-6"><h6>Upload Site Image/Document</h6><form method="post" enctype="multipart/form-data"><input type="hidden" name="upload_file" value="1"><?php include __DIR__ . '/project_select.php'; ?><input class="form-control my-2" type="file" name="site_file" required><input class="form-control my-2" name="caption" placeholder="Caption"><button class="btn btn-dark">Upload</button></form></div></div><a class="btn btn-outline-primary mt-3" href="/public/reports.php">View Reports</a>
</div>
<script>
async function loadSummary(){
  const r=await fetch('/public/api/dashboard_data.php'); const d=await r.json();
  document.getElementById('rt').innerText=`Active Projects: ${d.active_projects} | Avg Progress: ${d.avg_progress}% | Material Alerts: ${d.material_alerts} | Delay Alerts: ${d.delay_alerts}`;
}
loadSummary(); setInterval(loadSummary,5000);
</script></body></html>
