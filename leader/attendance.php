<?php
require_once '../config.php';
if (isAdmin()) redirect('../admin/dashboard.php');
if (!isLoggedIn()) redirect('../login.php');

$page_title = "Mark Attendance";
$active_page = "attendance";
$user_id = $_SESSION['user_id'];
$success = $error = '';

// Get group info
$stmt = $pdo->prepare("SELECT * FROM church_groups WHERE leader_id = ?");
$stmt->execute([$user_id]);
$group = $stmt->fetch();

if ($group) {
    $group_id = $group['id'];
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

    // Process attendance submission
    if (isset($_POST['save_attendance'])) {
        $attendance_data = $_POST['attendance'] ?? [];
        
        try {
            $pdo->beginTransaction();
            
            // Delete existing attendance for this group and date
            $stmt = $pdo->prepare("DELETE FROM attendance WHERE group_id = ? AND attendance_date = ?");
            $stmt->execute([$group_id, $date]);

            // Insert new attendance
            $stmt = $pdo->prepare("INSERT INTO attendance (member_id, group_id, attendance_date, status, marked_by) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($attendance_data as $m_id => $status) {
                $stmt->execute([$m_id, $group_id, $date, $status, $user_id]);
            }
            
            $pdo->commit();
            $success = "Attendance saved successfully for " . $date;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error saving attendance: " . $e->getMessage();
        }
    }

    // Fetch members and their attendance for the selected date
    $stmt = $pdo->prepare("SELECT m.*, a.status FROM members m LEFT JOIN attendance a ON m.id = a.member_id AND a.attendance_date = ? WHERE m.group_id = ?");
    $stmt->execute([$date, $group_id]);
    $members = $stmt->fetchAll();
}

include '../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Mark Attendance</h1>
    <form action="" method="GET" class="d-flex align-items-center">
        <label class="me-2 mb-0">Date:</label>
        <input type="date" name="date" class="form-control form-control-sm me-2" value="<?php echo $date; ?>" onchange="this.form.submit()">
    </form>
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
            <h6 class="m-0 font-weight-bold text-primary">Attendance for <?php echo htmlspecialchars($group['group_name']); ?> - <?php echo $date; ?></h6>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Member Name</th>
                                <th class="text-center">Present</th>
                                <th class="text-center">Absent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                                <td class="text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input" type="radio" name="attendance[<?php echo $member['id']; ?>]" value="present" <?php echo ($member['status'] == 'present' || empty($member['status'])) ? 'checked' : ''; ?> style="width: 20px; height: 20px;">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input" type="radio" name="attendance[<?php echo $member['id']; ?>]" value="absent" <?php echo ($member['status'] == 'absent') ? 'checked' : ''; ?> style="width: 20px; height: 20px;">
                                    </div>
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
                    <button type="submit" name="save_attendance" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-save me-2"></i> Save Attendance
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
