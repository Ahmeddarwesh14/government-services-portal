<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$allowed_roles = ['citizen', 'staff', 'admin'];

// تغيير الدور
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $uid  = (int) $_POST['user_id'];
    $role = $_POST['role'] ?? '';

    if (in_array($role, $allowed_roles) && $uid !== $_SESSION['user_id']) {
        $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$role, $uid]);
    }
    header('Location: users.php');
    exit;
}

// حذف مستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $uid = (int) $_POST['user_id'];
    if ($uid !== $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$uid]);
    }
    header('Location: users.php');
    exit;
}

$stmt = $pdo->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
<h2><?= $lang['users'] ?></h2>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['full name'] ?></th>
    <th><?= $lang['email'] ?></th>
    <th><?= $lang['role'] ?></th>
    <th><?= $lang['date'] ?></th>
    <th><?= $lang['procedures'] ?></th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= htmlspecialchars($u['full_name']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
    <td class="role-<?= $u['role'] ?>"><?= htmlspecialchars($u['role']) ?></td>
    <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
    <td>
        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
            <form method="post" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <select name="role" >
                    <option value="citizen" <?= $u['role'] === 'citizen' ? 'selected' : '' ?>>Citizen</option>
                    <option value="staff"   <?= $u['role'] === 'staff'   ? 'selected' : '' ?>>Staff</option>
                    <option value="admin"   <?= $u['role'] === 'admin'   ? 'selected' : '' ?>>Admin</option>
                </select>
                <button type="submit" name="change_role" class="btn-sm"><?= $lang['save'] ?></button>
            </form>
            |
            <form method="post" style="display:inline;" 
                  onsubmit="return confirm('<?= $lang['confirm_delete'] ?>')">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit" name="delete_user" class="btn-del"><?= $lang['delete'] ?></button>
            </form>
        <?php else: ?>
            —
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
