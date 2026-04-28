<?php
require_once '../config.php';
if (!isAdmin()) redirect('../login.php');

$page_title = "Manage Groups";
$active_page = "groups";
$success = $error = '';

// Add Group
if (isset($_POST['add_group'])) {
    $name = trim($_POST['group_name']);
    $desc = trim($_POST['description']);
    $leader = !empty($_POST['leader_id']) ? $_POST['leader_id'] : null;

    if (empty($name)) {
        $error = "Group name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO church_groups (group_name, description, leader_id) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $desc, $leader])) {
            $success = "Group added successfully!";
        } else {
            $error = "Failed to add group.";
        }
    }
}

// Delete Group
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM church_groups WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Group deleted successfully!";
    }
}

// Fetch all groups with leader names
$groups = $pdo->query("SELECT g.*, u.full_name as leader_name FROM church_groups g LEFT JOIN users u ON g.leader_id = u.id ORDER BY g.id DESC")->fetchAll();
// Fetch leaders for the dropdown
$leaders = $pdo->query("SELECT id, full_name FROM users WHERE role = 'leader'")->fetchAll();

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manage Groups</h1>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addGroupModal">
        <i class="fas fa-plus fa-sm text-white-50 me-2"></i> Add New Group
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
        <h6 class="m-0 font-weight-bold text-primary">All Groups</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Group Name</th>
                        <th>Leader</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groups as $group): ?>
                    <tr>
                        <td><?php echo $group['id']; ?></td>
                        <td><?php echo htmlspecialchars($group['group_name']); ?></td>
                        <td><?php echo $group['leader_name'] ? htmlspecialchars($group['leader_name']) : '<span class="text-muted">No Leader</span>'; ?></td>
                        <td><?php echo htmlspecialchars($group['description']); ?></td>
                        <td>
                            <a href="?delete=<?php echo $group['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($groups)): ?>
                        <tr><td colspan="5" class="text-center">No groups found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Group Modal -->
<div class="modal fade" id="addGroupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text" name="group_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign Leader</label>
                        <select name="leader_id" class="form-select">
                            <option value="">-- Select Leader --</option>
                            <?php foreach ($leaders as $leader): ?>
                                <option value="<?php echo $leader['id']; ?>"><?php echo htmlspecialchars($leader['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_group" class="btn btn-primary">Save Group</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
