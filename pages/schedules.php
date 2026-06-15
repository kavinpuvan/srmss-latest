<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Schedule.php";
require_once "../classes/Route.php";
require_once "../classes/Bus.php";
require_once "../classes/Driver.php";

$database = new Database();
$db = $database->getConnection();

$schedObj = new Schedule($db);

$message = "";
$messageType = "";

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $schedObj->route_id = $_POST['route_id'];
            $schedObj->bus_id = $_POST['bus_id'];
            $schedObj->driver_id = $_POST['driver_id'];
            $schedObj->departure_time = $_POST['departure_time'];
            $schedObj->arrival_time = $_POST['arrival_time'];
            $schedObj->status = $_POST['status'];

            if ($schedObj->hasConflict($schedObj->bus_id, $schedObj->driver_id, $schedObj->departure_time, $schedObj->arrival_time)) {
                $message = "Scheduling Conflict: The chosen Bus or Driver is already assigned to another schedule during this time range.";
                $messageType = "danger";
            } else {
                if ($schedObj->create()) {
                    $message = "Schedule created successfully!";
                    $messageType = "success";
                } else {
                    $message = "Unable to create schedule.";
                    $messageType = "danger";
                }
            }
        } elseif ($action === 'update') {
            $schedObj->id = $_POST['schedule_id'];
            $schedObj->route_id = $_POST['route_id'];
            $schedObj->bus_id = $_POST['bus_id'];
            $schedObj->driver_id = $_POST['driver_id'];
            $schedObj->departure_time = $_POST['departure_time'];
            $schedObj->arrival_time = $_POST['arrival_time'];
            $schedObj->status = $_POST['status'];

            if ($schedObj->hasConflict($schedObj->bus_id, $schedObj->driver_id, $schedObj->departure_time, $schedObj->arrival_time, $schedObj->id)) {
                $message = "Scheduling Conflict: The chosen Bus or Driver is already assigned to another schedule during this time range.";
                $messageType = "danger";
            } else {
                if ($schedObj->update()) {
                    $message = "Schedule updated successfully!";
                    $messageType = "success";
                } else {
                    $message = "Unable to update schedule.";
                    $messageType = "danger";
                }
            }
        } elseif ($action === 'delete') {
            $schedObj->id = $_POST['schedule_id'];

            if ($schedObj->delete()) {
                $message = "Schedule deleted successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to delete schedule.";
                $messageType = "danger";
            }
        }
    }
}

$schedulesStmt = $schedObj->getAllSchedules();
$schedules = $schedulesStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch lookup data for dropdowns
$routeObj = new Route($db);
$routes = $routeObj->getAll()->fetchAll(PDO::FETCH_ASSOC);

$busObj = new Bus($db);
$buses = $busObj->getAll()->fetchAll(PDO::FETCH_ASSOC);

$driverObj = new Driver($db);
$drivers = $driverObj->getAll()->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Schedule Management</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                <i class="fa-solid fa-plus me-1"></i> Add Schedule
            </button>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">Live Dispatch Schedule</h6>
            <span class="badge bg-success">Live Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Trip ID</th>
                            <th>Route</th>
                            <th>Bus No</th>
                            <th>Driver</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($schedules) > 0): ?>
                            <?php foreach ($schedules as $sched): ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-bold">#<?php echo str_pad($sched['id'], 4, "0", STR_PAD_LEFT); ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($sched['route_name']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($sched['bus_no']); ?></span></td>
                                    <td><?php echo htmlspecialchars($sched['driver_name']); ?></td>
                                    <td>
                                        <div class="small fw-bold text-dark"><?php echo date("H:i", strtotime($sched['departure_time'])); ?></div>
                                        <div class="small text-muted"><?php echo date("M d, Y", strtotime($sched['departure_time'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-dark"><?php echo date("H:i", strtotime($sched['arrival_time'])); ?></div>
                                        <div class="small text-muted"><?php echo date("M d, Y", strtotime($sched['arrival_time'])); ?></div>
                                    </td>
                                    <td>
                                        <?php if($sched['status'] == 'completed'): ?>
                                            <span class="badge bg-success rounded-pill px-3">Completed</span>
                                        <?php elseif($sched['status'] == 'active'): ?>
                                            <span class="badge bg-primary rounded-pill px-3">En Route</span>
                                        <?php elseif($sched['status'] == 'cancelled'): ?>
                                            <span class="badge bg-danger rounded-pill px-3">Cancelled</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark rounded-pill px-3">Scheduled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editScheduleModal<?php echo $sched['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteScheduleModal<?php echo $sched['id']; ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No schedules found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($schedules as $sched): ?>
                                <!-- Edit Schedule Modal -->
                                <div class="modal fade" id="editScheduleModal<?php echo $sched['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Schedule #<?php echo $sched['id']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="schedule_id" value="<?php echo $sched['id']; ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Route</label>
                                                        <select class="form-select" name="route_id" required>
                                                            <?php foreach($routes as $r): ?>
                                                                <option value="<?php echo $r['id']; ?>" <?php echo ($r['id'] == $sched['route_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($r['route_name']); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Bus</label>
                                                            <select class="form-select" name="bus_id" required>
                                                                <?php foreach($buses as $b): ?>
                                                                    <option value="<?php echo $b['id']; ?>" <?php echo ($b['id'] == $sched['bus_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($b['bus_no']); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Driver</label>
                                                            <select class="form-select" name="driver_id" required>
                                                                <?php foreach($drivers as $d): ?>
                                                                    <option value="<?php echo $d['id']; ?>" <?php echo ($d['id'] == $sched['driver_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Departure Time</label>
                                                            <input type="datetime-local" class="form-control" name="departure_time" value="<?php echo date('Y-m-d\TH:i', strtotime($sched['departure_time'])); ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Arrival Time</label>
                                                            <input type="datetime-local" class="form-control" name="arrival_time" value="<?php echo date('Y-m-d\TH:i', strtotime($sched['arrival_time'])); ?>" required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Status</label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="scheduled" <?php echo ($sched['status'] == 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                                                            <option value="active" <?php echo ($sched['status'] == 'active') ? 'selected' : ''; ?>>Active (En Route)</option>
                                                            <option value="completed" <?php echo ($sched['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                                            <option value="cancelled" <?php echo ($sched['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Schedule Modal -->
                                <div class="modal fade" id="deleteScheduleModal<?php echo $sched['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-body text-center p-4">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="schedule_id" value="<?php echo $sched['id']; ?>">
                                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger mb-3"></i>
                                                    <h5 class="fw-bold mb-3">Delete Schedule?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete Trip #<?php echo str_pad($sched['id'], 4, "0", STR_PAD_LEFT); ?>? This action cannot be undone.</p>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

<?php endforeach; ?>

<!-- Add Schedule Modal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Route</label>
                        <select class="form-select" name="route_id" required>
                            <option value="">Select Route</option>
                            <?php foreach($routes as $r): ?>
                                <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['route_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Bus</label>
                            <select class="form-select" name="bus_id" required>
                                <option value="">Select Bus</option>
                                <?php foreach($buses as $b): ?>
                                    <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['bus_no']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Driver</label>
                            <select class="form-select" name="driver_id" required>
                                <option value="">Select Driver</option>
                                <?php foreach($drivers as $d): ?>
                                    <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Departure Time</label>
                            <input type="datetime-local" class="form-control" name="departure_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Arrival Time</label>
                            <input type="datetime-local" class="form-control" name="arrival_time" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="scheduled">Scheduled</option>
                            <option value="active">Active (En Route)</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
