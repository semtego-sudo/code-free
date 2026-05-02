<?php
require_once __DIR__ . '/../../lib/auth.php';
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_project'])) {
    $stmt = $pdo->prepare('INSERT INTO projects(name, location, start_date, end_date, status, created_by) VALUES(?,?,?,?,?,?)');
    $stmt->execute([
        $_POST['name'], $_POST['location'], $_POST['start_date'], $_POST['end_date'], $_POST['status'], current_user()['id']
    ]);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $stmt = $pdo->prepare('INSERT INTO users(full_name, username, password_hash, role) VALUES(?,?,?,?)');
    $stmt->execute([$_POST['full_name'], $_POST['username'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['role']]);
}
$projects = $pdo->query('SELECT * FROM projects ORDER BY created_at DESC')->fetchAll();
$users = $pdo->query("SELECT id, full_name, username, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><div class="d-flex justify-content-between"><h3>Admin Dashboard</h3><a href="/public/logout.php" class="btn btn-outline-danger">Logout</a></div>
<div class="row mt-3"><div class="col-md-6"><h5>Create User</h5><form method="post" class="row g-2"><input type="hidden" name="create_user" value="1"><div class="col-6"><input class="form-control" name="full_name" placeholder="Full name" required></div><div class="col-6"><input class="form-control" name="username" placeholder="Username" required></div><div class="col-6"><input class="form-control" name="password" type="password" placeholder="Password" required></div><div class="col-6"><select class="form-select" name="role"><option value="engineer">Engineer</option><option value="admin">Admin</option></select></div><div class="col-12"><button class="btn btn-primary">Add User</button></div></form></div>
<div class="col-md-6"><h5>Create Project</h5><form method="post" class="row g-2"><input type="hidden" name="create_project" value="1"><div class="col-6"><input class="form-control" name="name" placeholder="Project name" required></div><div class="col-6"><input class="form-control" name="location" placeholder="Location" required></div><div class="col-6"><input class="form-control" type="date" name="start_date" required></div><div class="col-6"><input class="form-control" type="date" name="end_date" required></div><div class="col-6"><select class="form-select" name="status"><option>planned</option><option>active</option><option>delayed</option><option>completed</option></select></div><div class="col-12"><button class="btn btn-success">Add Project</button></div></form></div></div>
<hr><h5>Users</h5><table class="table table-sm"><tr><th>Name</th><th>Username</th><th>Role</th></tr><?php foreach($users as $u): ?><tr><td><?= htmlspecialchars($u['full_name']) ?></td><td><?= htmlspecialchars($u['username']) ?></td><td><?= htmlspecialchars($u['role']) ?></td></tr><?php endforeach; ?></table>
<h5>Projects</h5><table class="table table-sm"><tr><th>Name</th><th>Location</th><th>Status</th><th>Dates</th></tr><?php foreach($projects as $p): ?><tr><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars($p['location']) ?></td><td><?= htmlspecialchars($p['status']) ?></td><td><?= $p['start_date'] ?> - <?= $p['end_date'] ?></td></tr><?php endforeach; ?></table>
<a class="btn btn-outline-primary" href="/public/reports.php">View Reports</a>
</div></body></html>
