<?php
$page_title = 'About Me';
include '../includes/header.php';
include '../includes/config.php';

$message = '';

// Handle admin update
if (isset($_SESSION['admin_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description']);
    $imageName = $_FILES['image']['name'] ?? '';

    if (!empty($imageName)) {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        if (in_array($ext, $allowedTypes)) {
            $newImageName = uniqid('profile_') . '.' . $ext;
            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../assets/images/' . $newImageName
            );

            $stmt = $pdo->prepare("UPDATE about SET description = ?, image = ? WHERE id = 1");
            $stmt->execute([$description, $newImageName]);
        } else {
            $message = 'Invalid image format.';
        }
    } else {
        $stmt = $pdo->prepare("UPDATE about SET description = ? WHERE id = 1");
        $stmt->execute([$description]);
    }

    if (!$message) {
        $message = 'About section updated successfully!';
    }
}

// Fetch about data
$stmt = $pdo->query("SELECT * FROM about LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!-- Hero Section -->
<section class="about-hero py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 text-center order-lg-1">
                <div class="profile-wrapper">
                    <img 
                        src="../assets/images/<?php echo htmlspecialchars($about['image']); ?>" 
                        alt="Profile Picture"
                        class="profile-image"
                    >
                </div>
            </div>

            <div class="col-lg-6 order-lg-2">
                <h1 class="display-5 fw-bold mb-4">About Me</h1>
                <p class="lead text-muted">
                    <?php echo htmlspecialchars($about['description']); ?>
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Admin Edit Section -->
<?php if (isset($_SESSION['admin_id'])): ?>
<div class="container my-5">
    <div class="card shadow-sm p-4">
        <h3 class="mb-4">Edit About Me</h3>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea 
                    class="form-control" 
                    name="description" 
                    rows="6" 
                    required
                ><?php echo htmlspecialchars($about['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Profile Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <?php if ($about['image']): ?>
                    <img 
                        src="../assets/images/<?php echo htmlspecialchars($about['image']); ?>" 
                        class="mt-3 rounded shadow-sm"
                        width="120"
                    >
                <?php endif; ?>
            </div>

            <button class="btn btn-primary px-4">Update</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
