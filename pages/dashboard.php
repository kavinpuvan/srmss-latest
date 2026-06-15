<?php
// Include configurations and classes
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Bus.php";
require_once "../classes/Route.php";
require_once "../classes/Driver.php";
require_once "../classes/Schedule.php";
require_once "../classes/FuelLog.php";
require_once "../classes/Maintenance.php";

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate objects
$busObj = new Bus($db);
$routeObj = new Route($db);
$driverObj = new Driver($db);
$scheduleObj = new Schedule($db);
$fuelObj = new FuelLog($db);
$maintObj = new Maintenance($db);

// Fetch stats card metrics from DB
$totalBuses = $busObj->getCount();
$activeBuses = $busObj->getCountByStatus('active');
$totalRoutes = $routeObj->getCount();
$schedulesToday = $scheduleObj->getCountToday();
$pendingMaint = $maintObj->getPendingCount();

// Fetch all routes with coordinates for mapping
$mapRoutesQuery = "SELECT route_name, start_location, start_lat, start_lng, end_location, end_lat, end_lng FROM routes WHERE start_lat IS NOT NULL AND start_lng IS NOT NULL AND end_lat IS NOT NULL AND end_lng IS NOT NULL";
$mapRoutesStmt = $db->prepare($mapRoutesQuery);
$mapRoutesStmt->execute();
$mapRoutes = $mapRoutesStmt->fetchAll();

// Fetch upcoming schedules
$upcomingSchedulesStmt = $scheduleObj->getUpcomingSchedules(5);
$upcomingSchedules = $upcomingSchedulesStmt->fetchAll();

// Fetch recent maintenance tasks
$recentMaintStmt = $maintObj->getRecent(3);
$recentMaint = $recentMaintStmt->fetchAll();

// Fetch data for Chart.js: Fuel Costs by Day (Last 7 entries)
$chartQuery = "SELECT log_date, SUM(cost) as cost, SUM(fuel_amount_litres) as litres FROM fuel_logs GROUP BY log_date ORDER BY log_date ASC LIMIT 7";
$chartStmt = $db->prepare($chartQuery);
$chartStmt->execute();
$chartData = $chartStmt->fetchAll();

$dates = [];
$costs = [];
$litres = [];
foreach ($chartData as $data) {
    $dates[] = date("M d", strtotime($data['log_date']));
    $costs[] = (float)$data['cost'];
    $litres[] = (float)$data['litres'];
}

// Fallback values if DB is empty (just in case)
if (empty($dates)) {
    $dates = ['May 14', 'May 15', 'May 16', 'May 17', 'May 18', 'May 19', 'May 20'];
    $costs = [120.00, 150.00, 95.00, 210.00, 180.75, 120.38, 172.50];
    $litres = [80.0, 100.0, 63.3, 140.0, 120.5, 80.25, 115.0];
}

// Include page header & sidebar
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="container-fluid px-4 py-4">
    
    <!-- Top Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Dashboard Overview</h2>
        </div>
        <div class="d-flex align-items-center">
            <button class="btn btn-light border rounded-circle position-relative me-3 shadow-sm" style="width: 40px; height: 40px;">
                <i class="fa-solid fa-bell text-secondary"></i>
                <?php if ($pendingMaint > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                <?php endif; ?>
            </button>
            <span class="badge bg-primary px-3 py-2 text-uppercase rounded-pill shadow-sm">
                <?php echo htmlspecialchars($_SESSION['role']); ?>
            </span>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="mb-4">
        <h4 class="mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h4>
        <p class="text-muted">Here is the status of the depot and active routes for today.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Active Fleet</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?php echo $activeBuses; ?> <span class="fs-6 text-muted fw-normal">/ <?php echo $totalBuses; ?></span></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-bus fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Routes</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?php echo $totalRoutes; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-route fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Trips Today</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?php echo $schedulesToday; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-calendar-check fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Depot Alerts</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?php echo $pendingMaint; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-screwdriver-wrench fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Actions -->
    <div class="row g-4 mb-4">
        <!-- Chart Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-primary">Fleet Fuel Efficiency & Costs</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="position: relative; height: 300px; width: 100%;">
                        <canvas id="fuelChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Column -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="routes.php" class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center gap-2">
                                <i class="fa-solid fa-road-circle-check fs-4"></i>
                                <span class="small fw-semibold">Add Route</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="schedules.php" class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center gap-2">
                                <i class="fa-solid fa-calendar-plus fs-4"></i>
                                <span class="small fw-semibold">Schedule Trip</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="fuel_logs.php" class="btn btn-outline-info w-100 py-3 d-flex flex-column align-items-center gap-2">
                                <i class="fa-solid fa-gas-pump fs-4"></i>
                                <span class="small fw-semibold">Log Fuel</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="maintenance.php" class="btn btn-outline-warning w-100 py-3 d-flex flex-column align-items-center gap-2">
                                <i class="fa-solid fa-file-shield fs-4"></i>
                                <span class="small fw-semibold">Log Maint.</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alerts Timeline -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-danger">Recent Depot Alerts</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php if (count($recentMaint) > 0): ?>
                            <?php foreach ($recentMaint as $maint): ?>
                                <li class="list-group-item px-3 py-3">
                                    <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-semibold text-dark"><?php echo htmlspecialchars($maint['bus_no']); ?></h6>
                                        <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><?php echo date("M d", strtotime($maint['log_date'])); ?></small>
                                    </div>
                                    <p class="mb-1 small text-muted text-truncate"><?php echo htmlspecialchars($maint['description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="badge <?php echo ($maint['status'] == 'pending') ? 'bg-warning text-dark' : 'bg-success'; ?> rounded-pill">
                                            <?php echo htmlspecialchars($maint['status']); ?>
                                        </span>
                                        <span class="small fw-bold text-danger">Rs. <?php echo number_format($maint['cost'], 2); ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted py-4">No recent depot alerts.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Map Integration (Future Enhancement) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-success"><i class="fa-solid fa-map-location-dot me-2"></i>Live Trip Monitoring Map (Sri Lanka)</h6>
            <span class="badge bg-success">Online</span>
        </div>
        <div class="card-body p-0">
            <div id="sriLankaMap" style="height: 400px; width: 100%; border-bottom-left-radius: 0.375rem; border-bottom-right-radius: 0.375rem; z-index: 1;"></div>
        </div>
    </div>

    <!-- Upcoming Schedules Table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Upcoming Schedules & Driver Assignments</h6>
            <a href="schedules.php" class="btn btn-sm btn-primary">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted">
                        <tr>
                            <th class="ps-4">Departure</th>
                            <th>Route Name</th>
                            <th>Bus No</th>
                            <th>Driver</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($upcomingSchedules) > 0): ?>
                            <?php foreach ($upcomingSchedules as $sched): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?php echo date("h:i A", strtotime($sched['departure_time'])); ?></div>
                                        <div class="small text-muted"><?php echo date("M d, Y", strtotime($sched['departure_time'])); ?></div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-primary"><?php echo htmlspecialchars($sched['route_name']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                                            <?php echo htmlspecialchars($sched['bus_no']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 28px; height: 28px; font-size: 0.7rem;">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <span><?php echo htmlspecialchars($sched['driver_name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="pe-4">
                                        <?php 
                                        $badge_class = 'bg-info text-dark';
                                        if ($sched['status'] == 'completed') $badge_class = 'bg-success';
                                        if ($sched['status'] == 'active') $badge_class = 'bg-primary';
                                        if ($sched['status'] == 'scheduled') $badge_class = 'bg-warning text-dark';
                                        if ($sched['status'] == 'cancelled') $badge_class = 'bg-danger';
                                        ?>
                                        <span class="badge rounded-pill <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($sched['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fa-regular fa-calendar-xmark fa-3x mb-3 text-light"></i>
                                    <p class="mb-0">No schedules set for upcoming days.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Inject Chart.js & Leaflet Configuration -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Sri Lanka Map
        const map = L.map('sriLankaMap').setView([7.8731, 80.7718], 7); // Center of Sri Lanka
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add pins and lines for the routes dynamically
        const routesData = <?php echo json_encode($mapRoutes); ?>;
        const routeColors = ['#0d6efd', '#198754', '#dc3545', '#ffc107', '#6f42c1', '#fd7e14'];
        
        routesData.forEach((route, index) => {
            const color = routeColors[index % routeColors.length];
            const startLat = parseFloat(route.start_lat);
            const startLng = parseFloat(route.start_lng);
            const endLat = parseFloat(route.end_lat);
            const endLng = parseFloat(route.end_lng);
            
            if (!isNaN(startLat) && !isNaN(startLng)) {
                L.marker([startLat, startLng])
                    .addTo(map)
                    .bindPopup(`<b>Start: ${route.start_location}</b><br>Route: ${route.route_name}`);
            }
            
            if (!isNaN(endLat) && !isNaN(endLng)) {
                L.marker([endLat, endLng])
                    .addTo(map)
                    .bindPopup(`<b>End: ${route.end_location}</b><br>Route: ${route.route_name}`);
            }
            
            if (!isNaN(startLat) && !isNaN(startLng) && !isNaN(endLat) && !isNaN(endLng)) {
                L.polyline([[startLat, startLng], [endLat, endLng]], {
                    color: color,
                    weight: 4,
                    opacity: 0.7
                }).addTo(map).bindPopup(`<b>${route.route_name}</b><br>Distance: ${route.route_name}`);
            }
        });

        // Chart.js Configuration
        const ctx = document.getElementById('fuelChart').getContext('2d');
        
        const chartLabels = <?php echo json_encode($dates); ?>;
        const costData = <?php echo json_encode($costs); ?>;
        const litreData = <?php echo json_encode($litres); ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Fuel Cost (Rs.)',
                        data: costData,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Fuel Volume (L)',
                        data: litreData,
                        borderColor: '#198754',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#6c757d',
                            font: { family: 'system-ui, -apple-system, sans-serif' }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: '#6c757d' }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: {
                            color: '#6c757d',
                            callback: function(value) { return 'Rs. ' + value; }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            color: '#6c757d',
                            callback: function(value) { return value + ' L'; }
                        }
                    }
                }
            }
        });
    });
</script>

<?php require_once "../includes/footer.php"; ?>
