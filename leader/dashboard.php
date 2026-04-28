<?php
require_once '../config.php';
if (isLoggedIn() && isAdmin()) redirect('../admin/dashboard.php');
if (!isLoggedIn()) redirect('../login.php');

$page_title = "Leader Dashboard";
$active_page = "dashboard";
$user_id = $_SESSION['user_id'];

// Get group info
$stmt = $pdo->prepare("SELECT * FROM church_groups WHERE leader_id = ?");
$stmt->execute([$user_id]);
$group = $stmt->fetch();

$total_members = 0;
$today_attendance = 0;

if ($group) {
    $total_members = $pdo->prepare("SELECT COUNT(*) FROM members WHERE group_id = ?");
    $total_members->execute([$group['id']]);
    $total_members = $total_members->fetchColumn();

    $today_attendance = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE group_id = ? AND attendance_date = CURDATE() AND status = 'present'");
    $today_attendance->execute([$group['id']]);
    $today_attendance = $today_attendance->fetchColumn();
}

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Welcome, <?php echo $_SESSION['full_name']; ?></h1>
</div>

<?php if (!$group): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i> You have not been assigned to any group yet. Please contact the administrator.
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-primary h-100 py-2 shadow-sm" style="border-left: 4px solid #4e73df;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">My Group</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($group['group_name']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-church fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success h-100 py-2 shadow-sm" style="border-left: 4px solid #1cc88a;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Members</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_members; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Today's Overview</h6>
        </div>
        <div class="card-body">
            <p>Today's Date: <strong><?php echo date('Y-m-d'); ?></strong></p>
            <p>Attendance Marked: <strong><?php echo $today_attendance; ?> / <?php echo $total_members; ?></strong></p>
            <a href="attendance.php" class="btn btn-primary"><i class="fas fa-clipboard-check me-2"></i> Mark Attendance Now</a>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
