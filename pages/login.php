<?php
// Include configurations and classes
require_once "../config/db.php";
require_once "../classes/User.php";

// Initialize database
$database = new Database();
$db = $database->getConnection();

// Instantiate User object
$userObj = new User($db);

$error_msg = "";
$success_msg = "";

// Check for redirection messages
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'logged_out') {
        $success_msg = "You have been logged out successfully.";
    }
}

// Handle login post submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error_msg = "Please enter both username and password.";
    } else {
        if ($userObj->login($username, $password)) {
            // Redirect to dashboard on successful login
            header("Location: dashboard.php");
            exit;
        } else {
            $error_msg = "Invalid username or password.";
        }
    }
}

// Include page header
require_once "../includes/header.php";
?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow border-0" style="width: 100%; max-width: 450px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-bus fs-2"></i>
                </div>
                <h2 class="fw-bold text-primary mb-0">SRMSS</h2>
                <p class="text-muted small">Smart Route Management & Scheduling System</p>
            </div>

            <!-- Alert Messages -->
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo htmlspecialchars($error_msg); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($success_msg); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="login.php" method="POST" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label text-muted fw-semibold small text-uppercase">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="username" id="username" class="form-control border-start-0 ps-0" placeholder="Enter username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label text-muted fw-semibold small text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 px-0" placeholder="Enter password" required>
                        <button class="btn btn-outline-secondary border bg-white text-muted" type="button" id="password-toggle">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        Sign In <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
                    </button>
                </div>
            </form>

            <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size: 0.8rem;">
                <p class="mb-0 opacity-75">Default credentials: admin / 1234</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const passwordToggle = document.getElementById("password-toggle");
        if (passwordToggle) {
            passwordToggle.addEventListener("click", function() {
                const passwordInput = document.getElementById("password");
                const icon = this.querySelector("i");
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                } else {
                    passwordInput.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            });
        }
    });
</script>

<?php
// Include page footer
require_once "../includes/footer.php";
?>
