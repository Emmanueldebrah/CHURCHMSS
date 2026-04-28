<?php
require_once '../config.php';
if (!isAdmin()) redirect('../login.php');

$page_title = "Group Leaders";
$active_page = "leaders";
$success = $error = '';

// Add Leader
if (isset($_POST['add_leader'])) {
    $fullname = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (empty($fullname) || empty($username) || empty($_POST['password'])) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'leader')");
            $stmt->execute([$username, $password, $fullname]);
            $success = "Leader added successfully!";
        } catch (PDOException $e) {
            $error = "Username already exists or database error.";
        }
    }
}

// Delete Leader
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'leader'");
    if ($stmt->execute([$id])) {
        $success = "Leader deleted successfully!";
    }
}

$leaders = $pdo->query("SELECT * FROM users WHERE role = 'leader' ORDER BY id DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Group Leaders</h1>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addLeaderModal">
        <i class="fas fa-user-plus fa-sm text-white-50 me-2"></i> Add New Leader
    </button>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Leaders</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leaders as $leader): ?>
                    <tr>
                        <td><?php echo $leader['id']; ?></td>
                        <td><?php echo htmlspecialchars($leader['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($leader['username']); ?></td>
                        <td><?php echo $leader['created_at']; ?></td>
                        <td>
                            <a href="?delete=<?php echo $leader['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($leaders)): ?>
                        <tr><td colspan="5" class="text-center">No leaders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Leader Modal -->
<div class="modal fade" id="addLeaderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Leader</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_leader" class="btn btn-primary">Save Leader</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
