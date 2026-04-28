<?php
require_once '../config.php';
if (!isAdmin()) redirect('../login.php');

$page_title = "Contribution Reports";
$active_page = "contributions";

// Fetch unique event names for the dropdown
$events_stmt = $pdo->query("SELECT DISTINCT event_name FROM contributions ORDER BY event_name ASC");
$all_events = $events_stmt->fetchAll(PDO::FETCH_COLUMN);

$event_name = $_GET['event'] ?? ($all_events[0] ?? 'General');
$group_id = $_GET['group_id'] ?? 'all';

// Fetch groups for filter
$groups = $pdo->query("SELECT id, group_name FROM church_groups")->fetchAll();

// Build query
$query = "SELECT c.*, m.full_name, g.group_name 
          FROM contributions c 
          JOIN members m ON c.member_id = m.id 
          JOIN church_groups g ON c.group_id = g.id 
          WHERE c.event_name = ?";
$params = [$event_name];

if ($group_id !== 'all') {
    $query .= " AND c.group_id = ?";
    $params[] = $group_id;
}

$query .= " ORDER BY g.group_name ASC, m.full_name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll();

// Calculate total
$total_amount = 0;
foreach ($reports as $row) {
    $total_amount += $row['amount'];
}

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4 d-print-none">
    <h1 class="h3 mb-0 text-gray-800">Contribution Reports</h1>
    <button onclick="window.print()" class="btn btn-secondary shadow-sm">
        <i class="fas fa-print fa-sm text-white-50 me-2"></i> Print Report
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Contributions</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Select Event</label>
                <select name="event" class="form-select">
                    <?php if (empty($all_events)): ?>
                        <option value="General">No events found</option>
                    <?php else: ?>
                        <?php foreach ($all_events as $e): ?>
                            <option value="<?php echo htmlspecialchars($e); ?>" <?php echo ($event_name == $e) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($e); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Group</label>
                <select name="group_id" class="form-select">
                    <option value="all">All Groups</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?php echo $g['id']; ?>" <?php echo ($group_id == $g['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($g['group_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Report for: <?php echo htmlspecialchars($event_name); ?> (<?php echo $group_id == 'all' ? 'All Groups' : 'Selected Group'; ?>)</h6>
        <h6 class="m-0 font-weight-bold text-success">Total: <?php echo number_format($total_amount, 2); ?></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Member Name</th>
                        <th>Group</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['group_name']); ?></td>
                        <td><?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <?php if ($row['payment_status'] == 'completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Not Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($reports)): ?>
                        <tr><td colspan="4" class="text-center">No contribution records found.</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light font-weight-bold">
                        <td colspan="2" class="text-end"><strong>GRAND TOTAL:</strong></td>
                        <td colspan="2"><strong><?php echo number_format($total_amount, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .d-print-none { display: none !important; }
    #sidebar-wrapper { display: none !important; }
    #page-content-wrapper { padding: 0 !important; width: 100% !important; }
    .navbar { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    .card-header { background: white !important; border-bottom: 2px solid #000 !important; }
    body { background: white !important; }
}
</style>

<?php include '../includes/footer.php'; ?>
