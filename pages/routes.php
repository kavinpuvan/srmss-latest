<?php
require_once "../config/db.php";
require_once "../classes/User.php";
require_once "../classes/Route.php";

$database = new Database();
$db = $database->getConnection();

$routeObj = new Route($db);

$message = "";
$messageType = "";

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $routeObj->route_name = $_POST['route_name'];
            $routeObj->start_location = $_POST['start_location'];
            $routeObj->start_lat = !empty($_POST['start_lat']) ? $_POST['start_lat'] : null;
            $routeObj->start_lng = !empty($_POST['start_lng']) ? $_POST['start_lng'] : null;
            $routeObj->end_location = $_POST['end_location'];
            $routeObj->end_lat = !empty($_POST['end_lat']) ? $_POST['end_lat'] : null;
            $routeObj->end_lng = !empty($_POST['end_lng']) ? $_POST['end_lng'] : null;
            $routeObj->distance_km = $_POST['distance_km'];
            $routeObj->duration_minutes = $_POST['duration_minutes'];

            if ($routeObj->create()) {
                $message = "Route created successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to create route.";
                $messageType = "danger";
            }
        } elseif ($action === 'update') {
            $routeObj->id = $_POST['route_id'];
            $routeObj->route_name = $_POST['route_name'];
            $routeObj->start_location = $_POST['start_location'];
            $routeObj->start_lat = !empty($_POST['start_lat']) ? $_POST['start_lat'] : null;
            $routeObj->start_lng = !empty($_POST['start_lng']) ? $_POST['start_lng'] : null;
            $routeObj->end_location = $_POST['end_location'];
            $routeObj->end_lat = !empty($_POST['end_lat']) ? $_POST['end_lat'] : null;
            $routeObj->end_lng = !empty($_POST['end_lng']) ? $_POST['end_lng'] : null;
            $routeObj->distance_km = $_POST['distance_km'];
            $routeObj->duration_minutes = $_POST['duration_minutes'];

            if ($routeObj->update()) {
                $message = "Route updated successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to update route.";
                $messageType = "danger";
            }
        } elseif ($action === 'delete') {
            $routeObj->id = $_POST['route_id'];

            if ($routeObj->delete()) {
                $message = "Route deleted successfully!";
                $messageType = "success";
            } else {
                $message = "Unable to delete route.";
                $messageType = "danger";
            }
        }
    }
}

$routesStmt = $routeObj->getAll();
$routes = $routesStmt->fetchAll();

require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h3 mb-0 text-gray-800 fw-bold">Route Management</h2>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRouteModal">
                <i class="fa-solid fa-plus me-1"></i> Add Route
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
            <h6 class="m-0 fw-bold text-primary">Active Depot Routes</h6>
            <span class="badge bg-success">Live Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Route Name</th>
                            <th>Start Location</th>
                            <th>End Location</th>
                            <th>Distance</th>
                            <th>Est. Duration</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($routes) > 0): ?>
                            <?php foreach ($routes as $route): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?php echo $route['id']; ?></td>
                                    <td class="fw-bold text-primary"><?php echo htmlspecialchars($route['route_name']); ?></td>
                                    <td><?php echo htmlspecialchars($route['start_location']); ?></td>
                                    <td><?php echo htmlspecialchars($route['end_location']); ?></td>
                                    <td><?php echo number_format($route['distance_km'], 2); ?> km</td>
                                    <td><?php echo $route['duration_minutes']; ?> mins</td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editRouteModal<?php echo $route['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRouteModal<?php echo $route['id']; ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No routes found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($routes as $route): ?>
                                <!-- Edit Route Modal -->
                                <div class="modal fade" id="editRouteModal<?php echo $route['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Route</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="route_id" value="<?php echo $route['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small fw-bold">Route Name</label>
                                                        <input type="text" class="form-control" name="route_name" value="<?php echo htmlspecialchars($route['route_name']); ?>" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Start Location</label>
                                                            <input type="text" class="form-control" name="start_location" value="<?php echo htmlspecialchars($route['start_location']); ?>" required>
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Start Lat</label>
                                                            <input type="number" step="0.000001" class="form-control" name="start_lat" value="<?php echo $route['start_lat']; ?>">
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Start Lng</label>
                                                            <input type="number" step="0.000001" class="form-control" name="start_lng" value="<?php echo $route['start_lng']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">End Location</label>
                                                            <input type="text" class="form-control" name="end_location" value="<?php echo htmlspecialchars($route['end_location']); ?>" required>
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="form-label text-muted small fw-bold">End Lat</label>
                                                            <input type="number" step="0.000001" class="form-control" name="end_lat" value="<?php echo $route['end_lat']; ?>">
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="form-label text-muted small fw-bold">End Lng</label>
                                                            <input type="number" step="0.000001" class="form-control" name="end_lng" value="<?php echo $route['end_lng']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Distance (km)</label>
                                                            <input type="number" step="0.01" class="form-control" name="distance_km" value="<?php echo $route['distance_km']; ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label text-muted small fw-bold">Duration (mins)</label>
                                                            <input type="number" class="form-control" name="duration_minutes" value="<?php echo $route['duration_minutes']; ?>" required>
                                                        </div>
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

                                <!-- Delete Route Modal -->
                                <div class="modal fade" id="deleteRouteModal<?php echo $route['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <form method="POST">
                                                <div class="modal-body text-center p-4">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="route_id" value="<?php echo $route['id']; ?>">
                                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-danger mb-3"></i>
                                                    <h5 class="fw-bold mb-3">Delete Route?</h5>
                                                    <p class="text-muted small mb-4">Are you sure you want to delete <strong><?php echo htmlspecialchars($route['route_name']); ?></strong>? This action cannot be undone.</p>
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

<!-- Add Route Modal -->
<div class="modal fade" id="addRouteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Route Name</label>
                        <input type="text" class="form-control" name="route_name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Start Location</label>
                            <input type="text" class="form-control" name="start_location" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Start Lat</label>
                            <input type="number" step="0.000001" class="form-control" name="start_lat">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Start Lng</label>
                            <input type="number" step="0.000001" class="form-control" name="start_lng">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">End Location</label>
                            <input type="text" class="form-control" name="end_location" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">End Lat</label>
                            <input type="number" step="0.000001" class="form-control" name="end_lat">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">End Lng</label>
                            <input type="number" step="0.000001" class="form-control" name="end_lng">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Distance (km)</label>
                            <input type="number" step="0.01" class="form-control" name="distance_km" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Duration (mins)</label>
                            <input type="number" class="form-control" name="duration_minutes" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Route</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
