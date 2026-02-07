<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage Certificates';
include '../includes/header.php';
include '../includes/config.php';

$message = '';
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_certificate'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $title = trim($_POST['title'] ?? '');
            $issuer = trim($_POST['issuer'] ?? '');
            $image = $_FILES['image']['name'] ?? null;
            
            if (empty($title) || empty($issuer) || empty($image)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($title) > 255 || strlen($issuer) > 255) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
                    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) {
                        $message = '<div class="alert alert-danger">Invalid file type. Allowed: jpg, jpeg, png, gif, pdf</div>';
                    } else {
                        $newName = 'cert_' . time() . '.' . $ext;
                        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $newName);
                        $stmt = $pdo->prepare("INSERT INTO certificates (title, image, issuer) VALUES (?, ?, ?)");
                        $stmt->execute([htmlspecialchars($title), $newName, htmlspecialchars($issuer)]);
                        $message = '<div class="alert alert-success">Certificate added successfully!</div>';
                    }
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error adding certificate.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['edit_certificate'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $issuer = trim($_POST['issuer'] ?? '');
            
            if (empty($title) || empty($issuer)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($title) > 255 || strlen($issuer) > 255) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    $stmt = $pdo->prepare("UPDATE certificates SET title = ?, issuer = ? WHERE id = ?");
                    $stmt->execute([htmlspecialchars($title), htmlspecialchars($issuer), $id]);
                    $message = '<div class="alert alert-success">Certificate updated successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error updating certificate.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['delete_certificate'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM certificates WHERE id = ?");
                $stmt->execute([$id]);
                $message = '<div class="alert alert-success">Certificate deleted successfully!</div>';
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error deleting certificate.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch certificates
$stmt = $pdo->query("SELECT * FROM certificates ORDER BY id DESC");
$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">My Certificates</h1>
                <p class="lead">Showcasing my achievements and qualifications</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <h1>Manage Certificates</h1>
    <?php echo $message; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addCertificateModal">Add Certificate</button>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Issuer</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($certificates as $certificate): ?>
                <tr>
                    <td><?php echo htmlspecialchars($certificate['title']); ?></td>
                    <td><?php echo htmlspecialchars($certificate['issuer']); ?></td>
                    <td><img src="../assets/images/<?php echo htmlspecialchars($certificate['image'] ?? ''); ?>" width="50" alt="Certificate"></td>
                    <td>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editCertificateModal" 
                                data-id="<?php echo htmlspecialchars($certificate['id']); ?>"
                                data-title="<?php echo htmlspecialchars($certificate['title']); ?>"
                                data-issuer="<?php echo htmlspecialchars($certificate['issuer']); ?>">Edit</button>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($certificate['id']); ?>">
                                <button type="submit" name="delete_certificate" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Certificate Modal -->
<div class="modal fade" id="addCertificateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="issuer" class="form-label">Issuer</label>
                        <input type="text" class="form-control" id="issuer" name="issuer" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_certificate" class="btn btn-primary">Add Certificate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Certificate Modal -->
<div class="modal fade" id="editCertificateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="id" id="edit_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_issuer" class="form-label">Issuer</label>
                        <input type="text" class="form-control" id="edit_issuer" name="issuer" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_certificate" class="btn btn-primary">Update Certificate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editCertificateModal').addEventListener('show.bs.modal', function(e) {
    const button = e.relatedTarget;
    document.getElementById('edit_id').value = button.dataset.id;
    document.getElementById('edit_title').value = button.dataset.title;
    document.getElementById('edit_issuer').value = button.dataset.issuer;
});
</script>

<?php include '../includes/footer.php'; ?>
