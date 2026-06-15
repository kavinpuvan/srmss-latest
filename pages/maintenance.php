<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Maintenance.php";
require_once "../classes/Bus.php";

$database = new Database();
$db = $database->getConnection();

$maintObj = new Maintenance($db);
$busObj = new Bus($db);

$message = "";
$messageType = "";

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $maintObj->bus_id = $_POST['bus_id'];
            $maintObj->description = $_POST['description'];
            $maintObj->cost = $_POST['cost'];
            $maintObj->log_date = $_POST['log_date'];
            $maintObj->status = $_POST['status'];

            if ($maintObj->create()) {
                $message = "Maintenance log added successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to add maintenance log.";
                $messageType = "danger";
            }
        } elseif ($action === 'update') {
            $maintObj->id = $_POST['log_id'];
            $maintObj->bus_id = $_POST['bus_id'];
            $maintObj->description = $_POST['description'];
            $maintObj->cost = $_POST['cost'];
            $maintObj->log_date = $_POST['log_date'];
            $maintObj->status = $_POST['status'];

            if ($maintObj->update()) {
                $message = "Maintenance log updated successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to update maintenance log.";
                $messageType = "danger";
            }
        } elseif ($action === 'delete') {
            $maintObj->id = $_POST['log_id'];

            if ($maintObj->delete()) {
                $message = "Maintenance log deleted successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to delete maintenance log.";
                $messageType = "danger";
            }
        }
    }
}

$logsStmt = $maintObj->getAll();
$logs = $logsStmt->fetchAll();

$busesStmt = $busObj->getAll();
$buses = $busesStmt->fetchAll();

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Maintenance Logs</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMaintLogModal">
                <i class="fa-solid fa-plus me-1"></i> Log Maintenance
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
            <h6 class="m-0 fw-bold text-primary">Recent Maintenance Logs</h6>
            <span class="badge bg-success">Live Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Bus Number</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Cost (Rs.)</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($logs) > 0): ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?php echo $log['id']; ?></td>
                                    <td>
                                        <span class="badge bg-dark px-2 py-1 font-monospace fs-6">
                                            <?php echo htmlspecialchars($log['bus_no']); ?>
                                        </span>
                                    </td>
                                    <td class="text-secondary"><?php echo date("M d, Y", strtotime($log['log_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($log['description']); ?></td>
                                    <td class="fw-bold text-danger">Rs. <?php echo number_format($log['cost'], 2); ?></td>
                                    <td>
                                        <?php 
                                        $badge_class = 'bg-success';
                                        if ($log['status'] == 'pending') $badge_class = 'bg-warning text-dark';
                                        ?>
                                        <span class="badge rounded-pill <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($log['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editMaintLogModal<?php echo $log['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteMaintLogModal<?php echo $log['id']; ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No maintenance logs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($logs as $log): ?>
                                <!-- Edit Maintenance Log Modal -->
                                <div class="modal fade" id="editMaintLogModal<?php echo $log['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Maintenance Log</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="log_id" value="<?php echo $log['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Bus</label>
                                                        <select class="form-select" name="bus_id" required>
                                                            <?php foreach($buses as $bus): ?>
                                                                <option value="<?php echo $bus['id']; ?>" <?php echo ($bus['id'] == $log['bus_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($bus['bus_no']); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Description</label>
                                                        <textarea class="form-control" name="description" rows="3" required><?php echo htmlspecialchars($log['description']); ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Total Cost (Rs.)</label>
                                                        <input type="number" step="0.01" class="form-control" name="cost" value="<?php echo $log['cost']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Date</label>
                                                        <input type="date" class="form-control" name="log_date" value="<?php echo $log['log_date']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Status</label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="pending" <?php echo ($log['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="completed" <?php echo ($log['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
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

                                <!-- Delete Maintenance Log Modal -->
                                <div class="modal fade" id="deleteMaintLogModal<?php echo $log['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-body text-center p-4">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="log_id" value="<?php echo $log['id']; ?>">
                                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger mb-3"></i>
                                                    <h5 class="fw-bold mb-3">Delete Maintenance Log?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete this maintenance log?</p>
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

<!-- Add Maintenance Log Modal -->
<div class="modal fade" id="addMaintLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Log Maintenance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Bus</label>
                        <select class="form-select" name="bus_id" required>
                            <option value="">Select Bus</option>
                            <?php foreach($buses as $bus): ?>
                                <option value="<?php echo $bus['id']; ?>"><?php echo htmlspecialchars($bus['bus_no']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Total Cost (Rs.)</label>
                        <input type="number" step="0.01" class="form-control" name="cost" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Date</label>
                        <input type="date" class="form-control" name="log_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
