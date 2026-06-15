<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Driver.php";

$database = new Database();
$db = $database->getConnection();

$driverObj = new Driver($db);

$message = "";
$messageType = "";

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $driverObj->name = $_POST['name'];
            $driverObj->license_no = $_POST['license_no'];
            $driverObj->phone = $_POST['phone'];
            $driverObj->status = $_POST['status'];

            if ($driverObj->create()) {
                $message = "Driver added successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to add driver.";
                $messageType = "danger";
            }
        } elseif ($action === 'update') {
            $driverObj->id = $_POST['driver_id'];
            $driverObj->name = $_POST['name'];
            $driverObj->license_no = $_POST['license_no'];
            $driverObj->phone = $_POST['phone'];
            $driverObj->status = $_POST['status'];

            if ($driverObj->update()) {
                $message = "Driver updated successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to update driver.";
                $messageType = "danger";
            }
        } elseif ($action === 'delete') {
            $driverObj->id = $_POST['driver_id'];

            if ($driverObj->delete()) {
                $message = "Driver deleted successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to delete driver.";
                $messageType = "danger";
            }
        }
    }
}

$driversStmt = $driverObj->getAll();
$drivers = $driversStmt->fetchAll();

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Driver Management</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDriverModal">
                <i class="fa-solid fa-plus me-1"></i> Add Driver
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
            <h6 class="m-0 fw-bold text-primary">Active Drivers Roster</h6>
            <span class="badge bg-success">Live Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Name</th>
                            <th>License No.</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($drivers) > 0): ?>
                            <?php foreach ($drivers as $driver): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?php echo $driver['id']; ?></td>
                                    <td class="fw-bold text-dark">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <span><?php echo htmlspecialchars($driver['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="font-monospace text-muted"><?php echo htmlspecialchars($driver['license_no']); ?></td>
                                    <td><?php echo htmlspecialchars($driver['phone']); ?></td>
                                    <td>
                                        <?php 
                                        $badge_class = 'bg-success';
                                        if ($driver['status'] == 'on_leave') $badge_class = 'bg-warning text-dark';
                                        if ($driver['status'] == 'suspended') $badge_class = 'bg-danger';
                                        ?>
                                        <span class="badge rounded-pill <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($driver['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editDriverModal<?php echo $driver['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteDriverModal<?php echo $driver['id']; ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No drivers found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($drivers as $driver): ?>
                                <!-- Edit Driver Modal -->
                                <div class="modal fade" id="editDriverModal<?php echo $driver['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Driver</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="driver_id" value="<?php echo $driver['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Full Name</label>
                                                        <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($driver['name']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">License Number</label>
                                                        <input type="text" class="form-control" name="license_no" value="<?php echo htmlspecialchars($driver['license_no']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Phone Number</label>
                                                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($driver['phone']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Status</label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="active" <?php echo ($driver['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                            <option value="on_leave" <?php echo ($driver['status'] == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
                                                            <option value="suspended" <?php echo ($driver['status'] == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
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

                                <!-- Delete Driver Modal -->
                                <div class="modal fade" id="deleteDriverModal<?php echo $driver['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-body text-center p-4">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="driver_id" value="<?php echo $driver['id']; ?>">
                                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger mb-3"></i>
                                                    <h5 class="fw-bold mb-3">Delete Driver?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete <strong><?php echo htmlspecialchars($driver['name']); ?></strong>?</p>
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

<!-- Add Driver Modal -->
<div class="modal fade" id="addDriverModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Driver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Full Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">License Number</label>
                        <input type="text" class="form-control" name="license_no" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Phone Number</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active">Active</option>
                            <option value="on_leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
