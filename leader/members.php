<?php
require_once '../config.php';
if (isAdmin()) redirect('../admin/dashboard.php');
if (!isLoggedIn()) redirect('../login.php');

$page_title = "My Members";
$active_page = "members";
$user_id = $_SESSION['user_id'];

// Get group info
$stmt = $pdo->prepare("SELECT * FROM church_groups WHERE leader_id = ?");
$stmt->execute([$user_id]);
$group = $stmt->fetch();

$members = [];
if ($group) {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE group_id = ? ORDER BY full_name ASC");
    $stmt->execute([$group['id']]);
    $members = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">My Members</h1>
</div>

<?php if (!$group): ?>
    <div class="alert alert-warning">You are not assigned to any group.</div>
<?php else: ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Members of <?php echo htmlspecialchars($group['group_name']); ?></h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($member['phone']); ?></td>
                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                            <td><?php echo htmlspecialchars($member['address']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($members)): ?>
                            <tr><td colspan="4" class="text-center">No members found in your group.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
