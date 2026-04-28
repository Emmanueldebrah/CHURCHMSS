<?php
require_once '../config.php';
if (!isAdmin()) redirect('../login.php');

$page_title = "Attendance Reports";
$active_page = "reports";

$date_from = $_GET['date_from'] ?? date('Y-m-01');
$date_to = $_GET['date_to'] ?? date('Y-m-d');
$group_id = $_GET['group_id'] ?? 'all';

// Fetch groups for filter
$groups = $pdo->query("SELECT id, group_name FROM church_groups")->fetchAll();

// Build query
$query = "SELECT a.attendance_date, m.full_name, g.group_name, a.status 
          FROM attendance a 
          JOIN members m ON a.member_id = m.id 
          JOIN church_groups g ON a.group_id = g.id 
          WHERE a.attendance_date BETWEEN ? AND ?";
$params = [$date_from, $date_to];

if ($group_id !== 'all') {
    $query .= " AND a.group_id = ?";
    $params[] = $group_id;
}

$query .= " ORDER BY a.attendance_date DESC, g.group_name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reports = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4 d-print-none">
    <h1 class="h3 mb-0 text-gray-800">Attendance Reports</h1>
    <button onclick="window.print()" class="btn btn-secondary shadow-sm">
        <i class="fas fa-print fa-sm text-white-50 me-2"></i> Print Report
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Report</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-md-3">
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
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Attendance Report: <?php echo $date_from; ?> to <?php echo $date_to; ?></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Member Name</th>
                        <th>Group</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $row): ?>
                    <tr>
                        <td><?php echo $row['attendance_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['group_name']); ?></td>
                        <td>
                            <?php if ($row['status'] == 'present'): ?>
                                <span class="badge bg-success">Present</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($reports)): ?>
                        <tr><td colspan="4" class="text-center">No attendance records found for this period.</td></tr>
                    <?php endif; ?>
                </tbody>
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
