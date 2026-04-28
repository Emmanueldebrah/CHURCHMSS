<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | MPOASEI CENTRAL ATTENDANCE SYSTEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }
        #wrapper {
            display: flex;
            width: 100%;
        }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            color: white;
            transition: all 0.3s;
        }
        .sidebar-heading {
            padding: 1.5rem 1rem;
            font-size: 1.2rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .list-group-item {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            transition: all 0.3s;
        }
        .list-group-item:hover, .list-group-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .list-group-item i {
            margin-right: 10px;
            width: 20px;
        }
        #page-content-wrapper {
            width: 100%;
            overflow-x: hidden;
        }
        .navbar {
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 0.75rem 1.5rem;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 700;
            color: #4e73df;
        }
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .text-primary { color: #4e73df !important; }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <img src="../assets/logo.png" alt="Logo" style="max-width: 40px; margin-right: 10px;"> MPOASEI
            </div>
            <div class="list-group list-group-flush">
                <?php if (isAdmin()): ?>
                    <a href="../admin/dashboard.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="../admin/groups.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'groups') ? 'active' : ''; ?>">
                        <i class="fas fa-users-cog"></i> Manage Groups
                    </a>
                    <a href="../admin/leaders.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'leaders') ? 'active' : ''; ?>">
                        <i class="fas fa-user-tie"></i> Group Leaders
                    </a>
                    <a href="../admin/members.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'members') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> All Members
                    </a>
                    <a href="../admin/contributions.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'contributions') ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding-usd"></i> Contributions
                    </a>
                    <a href="../admin/reports.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'reports') ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                <?php else: ?>
                    <a href="../leader/dashboard.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="../leader/attendance.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'attendance') ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-check"></i> Mark Attendance
                    </a>
                    <a href="../leader/members.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'members') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> My Members
                    </a>
                    <a href="../leader/contributions.php" class="list-group-item list-group-item-action <?php echo ($active_page == 'contributions') ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding-usd"></i> Contributions
                    </a>
                <?php endif; ?>
                <a href="../logout.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <button class="btn btn-link d-md-none" id="sidebarToggle">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 d-none d-lg-inline text-gray-600 small">Welcome, <strong><?php echo $_SESSION['full_name']; ?></strong></span>
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=4e73df&color=fff" class="rounded-circle" width="32">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="container-fluid p-4">
