<?php
require_once __DIR__ . '/includes/functions.php';
require_admin();

$editable = ['full_name','father_name','mother_name','email','mobile','programme','branch','gender','category','city','state'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $action = post_string('action', 20);
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) throw new RuntimeException('Invalid admission record.');

        if ($action === 'delete') {
            $st = $pdo->prepare('DELETE FROM admission_applications WHERE id = ?');
            $st->execute([$id]);
            flash('success', $st->rowCount() ? 'Admission record deleted.' : 'Record not found.');
        } elseif ($action === 'update') {
            $data = [];
            foreach ($editable as $field) $data[$field] = post_string($field, $field === 'email' ? 190 : 120);
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid email address.');
            if (!preg_match('/^[0-9+() -]{10,20}$/', $data['mobile'])) throw new RuntimeException('Enter a valid mobile number.');
            if ($data['full_name'] === '') throw new RuntimeException('Student name is required.');
            $sql = 'UPDATE admission_applications SET ' . implode('=?, ', $editable) . '=? WHERE id=?';
            $st = $pdo->prepare($sql);
            $st->execute([...array_values($data), $id]);
            flash('success', 'Admission record updated successfully.');
        } else {
            throw new RuntimeException('Unknown action.');
        }
    } catch (Throwable $ex) {
        flash('error', $ex instanceof PDOException ? 'Database operation failed.' : $ex->getMessage());
    }
    header('Location: admin_admissions.php'); exit;
}

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editing = null;
if ($editId) {
    $st = $pdo->prepare('SELECT * FROM admission_applications WHERE id=?');
    $st->execute([$editId]);
    $editing = $st->fetch();
}
$rows = $pdo->query('SELECT id,full_name,email,mobile,programme,branch,gender,created_at FROM admission_applications ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Admissions | GCET Jammu</title><link rel="stylesheet" href="style2.css"><link rel="stylesheet" href="assets/project.css"></head><body>
<header class="site-header"><div class="container header-top"><div class="college-name"><h1>GCET Jammu — Admission Management</h1><p>Administrator: <?=e($_SESSION['admin_name'] ?? 'Admin')?></p></div></div></header>
<main class="project-panel"><div class="project-actions"><a href="admin-dashboard.php">Admin Dashboard</a><a href="admin-logout.php">Logout</a></div>
<?php show_flash(); ?>
<?php if ($editing): ?>
<h2>Edit Admission #<?=e($editing['id'])?></h2>
<form class="project-form" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?=e($editing['id'])?>">
<?php foreach ($editable as $field): ?><div><label for="<?=e($field)?>"><?=e(ucwords(str_replace('_',' ',$field)))?></label><input id="<?=e($field)?>" name="<?=e($field)?>" value="<?=e($editing[$field] ?? '')?>" required></div><?php endforeach; ?>
<div class="full"><button class="btn" type="submit">Save Changes</button> <a class="btn" href="admin_admissions.php">Cancel</a></div></form>
<?php endif; ?>
<h2>Admission Applications (<?=count($rows)?>)</h2><div style="overflow-x:auto"><table class="project-table"><thead><tr><th>ID</th><th>Student</th><th>Email / Mobile</th><th>Programme / Branch</th><th>Gender</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?=e($r['id'])?></td><td><?=e($r['full_name'])?></td><td><?=e($r['email'])?><br><?=e($r['mobile'])?></td><td><?=e($r['programme'])?><br><?=e($r['branch'])?></td><td><?=e($r['gender'])?></td><td><?=e($r['created_at'])?></td><td><a href="admin_admissions.php?edit=<?=e($r['id'])?>">Edit</a><form method="post" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this admission record?');"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=e($r['id'])?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7">No admission applications yet.</td></tr><?php endif; ?></tbody></table></div></main></body></html>
