<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Bus.php";

$database = new Database();
$db = $database->getConnection();

$busObj = new Bus($db);

$message = "";
$messageType = "";

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $busObj->bus_no = $_POST['bus_no'];
            $busObj->model = $_POST['model'];
            $busObj->capacity = $_POST['capacity'];
            $busObj->status = $_POST['status'];

            if ($busObj->create()) {
                $message = "Bus added successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to add bus.";
                $messageType = "danger";
            }
        } elseif ($action === 'update') {
            $busObj->id = $_POST['bus_id'];
            $busObj->bus_no = $_POST['bus_no'];
            $busObj->model = $_POST['model'];
            $busObj->capacity = $_POST['capacity'];
            $busObj->status = $_POST['status'];

            if ($busObj->update()) {
                $message = "Bus updated successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to update bus.";
                $messageType = "danger";
            }
        } elseif ($action === 'delete') {
            $busObj->id = $_POST['bus_id'];

            if ($busObj->delete()) {
                $message = "Bus deleted successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to delete bus.";
                $messageType = "danger";
            }
        }
    }
}

$busesStmt = $busObj->getAll();
$buses = $busesStmt->fetchAll();

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Bus Fleet Management</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBusModal">
                <i class="fa-solid fa-plus me-1"></i> Add Bus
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
            <h6 class="m-0 fw-bold text-primary">Active Bus Fleet</h6>
            <span class="badge bg-success">Live Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Bus Number</th>
                            <th>Model / Specifications</th>
                            <th>Seat Capacity</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($buses) > 0): ?>
                            <?php foreach ($buses as $bus): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?php echo $bus['id']; ?></td>
                                    <td>
                                        <span class="badge bg-dark px-2 py-1 font-monospace fs-6">
                                            <?php echo htmlspecialchars($bus['bus_no']); ?>
                                        </span>
                                    </td>
                                    <td class="fw-semibold text-secondary"><?php echo htmlspecialchars($bus['model']); ?></td>
                                    <td><?php echo $bus['capacity']; ?> seats</td>
                                    <td>
                                        <?php 
                                        $badge_class = 'bg-success';
                                        if ($bus['status'] == 'maintenance') $badge_class = 'bg-warning text-dark';
                                        if ($bus['status'] == 'inactive') $badge_class = 'bg-danger';
                                        ?>
                                        <span class="badge rounded-pill <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($bus['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editBusModal<?php echo $bus['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBusModal<?php echo $bus['id']; ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No buses found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($buses as $bus): ?>
                                <!-- Edit Bus Modal -->
                                <div class="modal fade" id="editBusModal<?php echo $bus['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Bus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="bus_id" value="<?php echo $bus['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Bus Number</label>
                                                        <input type="text" class="form-control" name="bus_no" value="<?php echo htmlspecialchars($bus['bus_no']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Model / Specs</label>
                                                        <input type="text" class="form-control" name="model" value="<?php echo htmlspecialchars($bus['model']); ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Capacity (Seats)</label>
                                                        <input type="number" class="form-control" name="capacity" value="<?php echo $bus['capacity']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Status</label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="active" <?php echo ($bus['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                            <option value="maintenance" <?php echo ($bus['status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                                            <option value="inactive" <?php echo ($bus['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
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

                                <!-- Delete Bus Modal -->
                                <div class="modal fade" id="deleteBusModal<?php echo $bus['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-body text-center p-4">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="bus_id" value="<?php echo $bus['id']; ?>">
                                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger mb-3"></i>
                                                    <h5 class="fw-bold mb-3">Delete Bus?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete <strong><?php echo htmlspecialchars($bus['bus_no']); ?></strong>?</p>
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

<!-- Add Bus Modal -->
<div class="modal fade" id="addBusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Bus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Bus Number</label>
                        <input type="text" class="form-control" name="bus_no" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Model / Specs</label>
                        <input type="text" class="form-control" name="model" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Capacity (Seats)</label>
                        <input type="number" class="form-control" name="capacity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active">Active</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Bus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
