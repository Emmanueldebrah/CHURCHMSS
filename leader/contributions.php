<?php
require_once '../config.php';
if (isAdmin()) redirect('../admin/dashboard.php');
if (!isLoggedIn()) redirect('../login.php');

$page_title = "Manage Contributions";
$active_page = "contributions";
$user_id = $_SESSION['user_id'];
$success = $error = '';

// Get group info
$stmt = $pdo->prepare("SELECT * FROM church_groups WHERE leader_id = ?");
$stmt->execute([$user_id]);
$group = $stmt->fetch();

if ($group) {
    $group_id = $group['id'];
    
    // Fetch unique event names for the dropdown
    $events_stmt = $pdo->query("SELECT DISTINCT event_name FROM contributions ORDER BY event_name ASC");
    $all_events = $events_stmt->fetchAll(PDO::FETCH_COLUMN);

    $event_name = $_GET['event'] ?? ($all_events[0] ?? 'General');

    // Process contribution submission
    if (isset($_POST['save_contributions'])) {
        $contrib_data = $_POST['contributions'] ?? [];
        $target_event = $_POST['target_event'];
        
        try {
            $pdo->beginTransaction();
            
            foreach ($contrib_data as $m_id => $data) {
                $amount = !empty($data['amount']) ? $data['amount'] : 0;
                $status = $data['status'] ?? 'not completed';
                
                // Check if entry exists
                $check = $pdo->prepare("SELECT id FROM contributions WHERE member_id = ? AND event_name = ?");
                $check->execute([$m_id, $target_event]);
                $existing = $check->fetch();
                
                if ($existing) {
                    $stmt = $pdo->prepare("UPDATE contributions SET amount = ?, payment_status = ?, recorded_by = ? WHERE id = ?");
                    $stmt->execute([$amount, $status, $user_id, $existing['id']]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO contributions (member_id, group_id, event_name, amount, payment_status, recorded_by) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$m_id, $group_id, $target_event, $amount, $status, $user_id]);
                }
            }
            
            $pdo->commit();
            $success = "Contributions saved successfully for " . htmlspecialchars($target_event);
            // Refresh event list
            $events_stmt = $pdo->query("SELECT DISTINCT event_name FROM contributions ORDER BY event_name ASC");
            $all_events = $events_stmt->fetchAll(PDO::FETCH_COLUMN);
            $event_name = $target_event;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error saving contributions: " . $e->getMessage();
        }
    }

    // Fetch members and their contributions for the selected event
    $stmt = $pdo->prepare("SELECT m.*, c.amount, c.payment_status FROM members m LEFT JOIN contributions c ON m.id = c.member_id AND c.event_name = ? WHERE m.group_id = ?");
    $stmt->execute([$event_name, $group_id]);
    $members = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Contributions</h1>
    <div class="d-flex">
        <form action="" method="GET" class="d-flex align-items-center me-2">
            <label class="me-2 mb-0">Select Event:</label>
            <select name="event" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                <?php foreach ($all_events as $e): ?>
                    <option value="<?php echo htmlspecialchars($e); ?>" <?php echo ($event_name == $e) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($e); ?>
                    </option>
                <?php endforeach; ?>
                <?php if (empty($all_events)): ?>
                    <option value="General">General</option>
                <?php endif; ?>
            </select>
        </form>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newEventModal">
            <i class="fas fa-plus"></i> New Event
        </button>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<?php if (!$group): ?>
    <div class="alert alert-warning">You are not assigned to any group.</div>
<?php else: ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Contributions for <?php echo htmlspecialchars($group['group_name']); ?> - <?php echo htmlspecialchars($event_name); ?></h6>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <input type="hidden" name="target_event" value="<?php echo htmlspecialchars($event_name); ?>">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Member Name</th>
                                <th>Amount Paid</th>
                                <th>Payment Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                                <td>
                                    <input type="number" step="0.01" name="contributions[<?php echo $member['id']; ?>][amount]" class="form-control form-control-sm" value="<?php echo $member['amount'] ?? '0.00'; ?>">
                                </td>
                                <td>
                                    <select name="contributions[<?php echo $member['id']; ?>][status]" class="form-select form-select-sm">
                                        <option value="not completed" <?php echo ($member['payment_status'] == 'not completed') ? 'selected' : ''; ?>>Not Completed</option>
                                        <option value="completed" <?php echo ($member['payment_status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($members)): ?>
                                <tr><td colspan="3" class="text-center">No members found in your group.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!empty($members)): ?>
                <div class="mt-3">
                    <button type="submit" name="save_contributions" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-save me-2"></i> Save Contributions
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- New Event Modal -->
<div class="modal fade" id="newEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Event Contribution</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="GET">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Event Name</label>
                        <input type="text" name="event" class="form-control" placeholder="e.g. Harvest 2026" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create & Load</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
