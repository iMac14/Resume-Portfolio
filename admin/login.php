<?php
session_start();
include '../includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Security validation failed. Please try again.';
        $messageType = 'danger';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Validate input
        if (empty($username) || empty($password)) {
            $message = 'Please enter both username and password.';
            $messageType = 'warning';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: index.php');
                    exit;
                } else {
                    $message = 'Invalid username or password.';
                    $messageType = 'danger';
                }
            } catch (PDOException $e) {
                error_log("Login Error: " . $e->getMessage());
                $message = 'An error occurred. Please try again later.';
                $messageType = 'danger';
            }
        }
    }
}

$page_title = 'Admin Login';
include '../includes/header.php';
$csrf_token = generateCSRFToken();
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card hover-card">
                <div class="card-header bg-primary">
                    <h3 class="text-white mb-0"><i class="fas fa-lock me-2"></i>Admin Login</h3>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                            <i class="fas fa-<?php echo $messageType === 'danger' ? 'exclamation-circle' : 'info-circle'; ?> me-2"></i>
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">
                                <i class="fas fa-user me-2" style="color: var(--primary);"></i>Username
                            </label>
                            <input type="text" class="form-control" id="username" name="username" required 
                                   placeholder="Enter your username" autocomplete="username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-key me-2" style="color: var(--primary);"></i>Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" required 
                                   placeholder="Enter your password" autocomplete="current-password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a href="../client/index.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-home me-1"></i>Back to Portfolio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
