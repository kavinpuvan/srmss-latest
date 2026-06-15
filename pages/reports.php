<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/FuelLog.php";
require_once "../classes/Maintenance.php";
require_once "../classes/Schedule.php";

$database = new Database();
$db = $database->getConnection();

$start_date = isset($_GET['start_date']) && $_GET['start_date'] !== '' ? $_GET['start_date'] : null;
$end_date = isset($_GET['end_date']) && $_GET['end_date'] !== '' ? $_GET['end_date'] : null;

$fuelObj = new FuelLog($db);
$totalFuelCost = $fuelObj->getTotalCost($start_date, $end_date);

$maintObj = new Maintenance($db);
$totalMaintCost = $maintObj->getTotalCost($start_date, $end_date);

// Aggregate Data for Reporting
$scheduleObj = new Schedule($db);

// Get total trips completed
$tripQuery = "SELECT COUNT(*) as total FROM schedules WHERE status = 'completed'";
if ($start_date) {
    $tripQuery .= " AND arrival_time >= :start_date";
}
if ($end_date) {
    $tripQuery .= " AND arrival_time <= :end_date";
}
$tripStmt = $db->prepare($tripQuery);
if ($start_date) {
    $tripStmt->bindValue(':start_date', $start_date . ' 00:00:00');
}
if ($end_date) {
    $tripStmt->bindValue(':end_date', $end_date . ' 23:59:59');
}
$tripStmt->execute();
$completedTrips = $tripStmt->fetch()['total'];

// Get fuel logs by bus
$fuelBusQuery = "SELECT b.bus_no, SUM(f.fuel_amount_litres) as total_litres, SUM(f.cost) as total_cost 
                 FROM fuel_logs f JOIN buses b ON f.bus_id = b.id";
$fuelConditions = [];
if ($start_date) {
    $fuelConditions[] = "f.log_date >= :start_date";
}
if ($end_date) {
    $fuelConditions[] = "f.log_date <= :end_date";
}
if (!empty($fuelConditions)) {
    $fuelBusQuery .= " WHERE " . implode(" AND ", $fuelConditions);
}
$fuelBusQuery .= " GROUP BY b.id ORDER BY total_cost DESC LIMIT 5";

$fuelBusStmt = $db->prepare($fuelBusQuery);
if ($start_date) {
    $fuelBusStmt->bindParam(':start_date', $start_date);
}
if ($end_date) {
    $fuelBusStmt->bindParam(':end_date', $end_date);
}
$fuelBusStmt->execute();
$fuelByBus = $fuelBusStmt->fetchAll();

// Get maintenance logs by bus
$maintBusQuery = "SELECT b.bus_no, COUNT(m.id) as log_count, SUM(m.cost) as total_cost 
                  FROM maintenance_logs m JOIN buses b ON m.bus_id = b.id";
$maintConditions = [];
if ($start_date) {
    $maintConditions[] = "m.log_date >= :start_date";
}
if ($end_date) {
    $maintConditions[] = "m.log_date <= :end_date";
}
if (!empty($maintConditions)) {
    $maintBusQuery .= " WHERE " . implode(" AND ", $maintConditions);
}
$maintBusQuery .= " GROUP BY b.id ORDER BY total_cost DESC LIMIT 5";

$maintBusStmt = $db->prepare($maintBusQuery);
if ($start_date) {
    $maintBusStmt->bindParam(':start_date', $start_date);
}
if ($end_date) {
    $maintBusStmt->bindParam(':end_date', $end_date);
}
$maintBusStmt->execute();
$maintByBus = $maintBusStmt->fetchAll();

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4" id="reportArea">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Depot Analytics & Reports</h2>
        </div>
        <div>
            <button class="btn btn-primary" id="exportPdfBtn">
                <i class="fa-solid fa-file-pdf me-1"></i> Export to PDF
            </button>
        </div>
    </div>

    <!-- Date Filter Form -->
    <div class="card border-0 shadow-sm mb-4 filter-card">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">Start Date</label>
                    <input type="date" class="form-control" name="start_date" value="<?php echo htmlspecialchars($start_date ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">End Date</label>
                    <input type="date" class="form-control" name="end_date" value="<?php echo htmlspecialchars($end_date ?? ''); ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="reports.php" class="btn btn-light border">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body">
                    <div class="text-white-50 small text-uppercase fw-bold mb-1">Total Fuel Cost</div>
                    <div class="h3 mb-0 fw-bold">Rs. <?php echo number_format($totalFuelCost, 2); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-warning text-dark">
                <div class="card-body">
                    <div class="text-dark small opacity-75 text-uppercase fw-bold mb-1">Total Maintenance</div>
                    <div class="h3 mb-0 fw-bold">Rs. <?php echo number_format($totalMaintCost, 2); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-success text-white">
                <div class="card-body">
                    <div class="text-white-50 small text-uppercase fw-bold mb-1">Total Expenses</div>
                    <div class="h3 mb-0 fw-bold">Rs. <?php echo number_format($totalFuelCost + $totalMaintCost, 2); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-info text-white">
                <div class="card-body">
                    <div class="text-white-50 small text-uppercase fw-bold mb-1">Completed Trips</div>
                    <div class="h3 mb-0 fw-bold"><?php echo $completedTrips; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Tables -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Top 5 Fuel Consumers</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Bus Number</th>
                                    <th>Total Litres</th>
                                    <th class="text-end pe-4">Total Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($fuelByBus) > 0): ?>
                                    <?php foreach($fuelByBus as $f): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold"><?php echo htmlspecialchars($f['bus_no']); ?></td>
                                            <td><?php echo number_format($f['total_litres'], 2); ?> L</td>
                                            <td class="text-end pe-4 text-danger fw-semibold">Rs. <?php echo number_format($f['total_cost'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center py-3">No data available.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-warning">Top 5 Costliest Maintenance</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Bus Number</th>
                                    <th>Log Entries</th>
                                    <th class="text-end pe-4">Total Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($maintByBus) > 0): ?>
                                    <?php foreach($maintByBus as $m): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold"><?php echo htmlspecialchars($m['bus_no']); ?></td>
                                            <td><?php echo $m['log_count']; ?> entries</td>
                                            <td class="text-end pe-4 text-danger fw-semibold">Rs. <?php echo number_format($m['total_cost'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center py-3">No data available.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
document.getElementById('exportPdfBtn').addEventListener('click', function() {
    const element = document.getElementById('reportArea');
    const btn = this;
    const filterCard = document.querySelector('.filter-card');
    
    // Temporarily hide UI elements for the PDF
    btn.style.display = 'none';
    if(filterCard) filterCard.style.display = 'none';
    
    const opt = {
      margin:       0.5,
      filename:     'SRMSS_Depot_Report.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2 },
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    
    // Generate PDF
    html2pdf().set(opt).from(element).save().then(() => {
        // Restore UI elements
        btn.style.display = 'inline-block';
        if(filterCard) filterCard.style.display = 'block';
    });
});
</script>

<style>
@media print {
    .sidebar, .navbar, .btn, .filter-card {
        display: none !important;
    }
    #reportArea {
        padding: 0 !important;
        margin: 0 !important;
    }
    .shadow-sm {
        box-shadow: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
    }
}
</style>

<?php require_once "../includes/footer.php"; ?>
