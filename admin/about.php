<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage About';
include '../includes/header.php';
include '../includes/config.php';

$message = '';
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF token validation
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
    } else {
        $description = trim($_POST['description']);
        
        // Validate input
        if (empty($description)) {
            $message = '<div class="alert alert-danger">Description cannot be empty.</div>';
        } elseif (strlen($description) > 5000) {
            $message = '<div class="alert alert-danger">Description is too long (max 5000 characters).</div>';
        } else {
            $image = $_FILES['image']['name'] ?? null;
            try {
                if ($image) {
                    // Validate file type
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) {
                        $message = '<div class="alert alert-danger">Invalid file type. Allowed: jpg, jpeg, png, gif</div>';
                    } else {
                        $newName = 'about_' . time() . '.' . $ext;
                        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $newName);
                        $stmt = $pdo->prepare("UPDATE about SET description = ?, image = ? WHERE id = 1");
                        $stmt->execute([$description, $newName]);
                        $message = '<div class="alert alert-success">About section updated successfully!</div>';
                    }
                } else {
                    $stmt = $pdo->prepare("UPDATE about SET description = ? WHERE id = 1");
                    $stmt->execute([$description]);
                    $message = '<div class="alert alert-success">About section updated successfully!</div>';
                }
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error updating about section.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch about data
$stmt = $pdo->query("SELECT * FROM about LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Manage About Me</h1>
    <?php echo $message; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($about['description'] ?? ''); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Profile Image</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <?php if ($about && $about['image']): ?>
                <img src="../assets/images/<?php echo htmlspecialchars($about['image']); ?>" width="100" class="mt-2" alt="Profile">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update About</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
