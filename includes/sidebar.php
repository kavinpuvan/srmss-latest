<?php
// Get current user details
$user = User::getCurrentUser();
$fullname = $user ? $user['fullname'] : 'Guest User';
$role = $user ? $user['role'] : 'Viewer';

$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page, $current) {
    return ($page == $current) ? 'active bg-primary text-white shadow-sm' : 'text-dark';
}
?>
<!-- Sidebar (Bootstrap Col) -->
<div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-white border-end shadow-sm" style="min-height: 100vh;">
    <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
        <a href="dashboard.php" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-dark text-decoration-none border-bottom w-100 mt-2">
            <span class="fs-5 d-none d-sm-inline fw-bold text-primary"><i class="fa-solid fa-bus me-2"></i> SRMSS</span>
        </a>
        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100 mt-3" id="menu">
            <li class="nav-item w-100 mb-1">
                <a href="dashboard.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('dashboard.php', $current_page); ?>">
                    <i class="fa-solid fa-chart-pie fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="routes.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('routes.php', $current_page); ?>">
                    <i class="fa-solid fa-route fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Routes</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="schedules.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('schedules.php', $current_page); ?>">
                    <i class="fa-solid fa-calendar-days fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Schedules</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="buses.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('buses.php', $current_page); ?>">
                    <i class="fa-solid fa-bus fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Buses</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="drivers.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('drivers.php', $current_page); ?>">
                    <i class="fa-solid fa-id-card fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Drivers</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="fuel_logs.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('fuel_logs.php', $current_page); ?>">
                    <i class="fa-solid fa-gas-pump fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Fuel Logs</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="maintenance.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('maintenance.php', $current_page); ?>">
                    <i class="fa-solid fa-screwdriver-wrench fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Maintenance</span>
                </a>
            </li>
            <li class="nav-item w-100 mb-1">
                <a href="reports.php" class="nav-link rounded align-middle px-3 py-2 <?php echo isActive('reports.php', $current_page); ?>">
                    <i class="fa-solid fa-file-invoice-dollar fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Reports</span>
                </a>
            </li>
            <li class="nav-item w-100 mt-4 border-top pt-2">
                <a href="logout.php" class="nav-link rounded text-danger align-middle px-3 py-2">
                    <i class="fa-solid fa-right-from-bracket fa-fw"></i> <span class="ms-1 d-none d-sm-inline">Logout</span>
                </a>
            </li>
        </ul>
        <hr class="w-100 border-secondary">
        <div class="dropdown pb-4 w-100">
            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle px-2" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 32px; height: 32px; font-weight: bold;">
                    <?php echo substr($fullname, 0, 1); ?>
                </div>
                <span class="d-none d-sm-inline mx-1 fw-semibold"><?php echo htmlspecialchars($fullname); ?></span>
            </a>
            <ul class="dropdown-menu text-small shadow">
                <li><span class="dropdown-item-text text-muted small">Role: <?php echo ucfirst(htmlspecialchars($role)); ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket fa-fw me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content Area Wrapper (Col) starts here -->
<div class="col d-flex flex-column min-vh-100 bg-light">
