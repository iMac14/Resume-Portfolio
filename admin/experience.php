<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage Experience';
include '../includes/header.php';
include '../includes/config.php';
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">My Experience</h1>
                <p class="lead">Showcasing my professional journey and career milestones</p>
            </div>
        </div>
    </div>
</section>

<?php
$message = '';
$editData = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_experience'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $job_title = trim($_POST['job_title'] ?? '');
            $company = trim($_POST['company'] ?? '');
            $start_date = trim($_POST['start_date'] ?? '');
            $end_date = trim($_POST['end_date'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            if (empty($job_title) || empty($company) || empty($start_date)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($job_title) > 255 || strlen($company) > 255) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO experiences (job_title, company, start_date, end_date, description) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([htmlspecialchars($job_title), htmlspecialchars($company), $start_date, $end_date, htmlspecialchars($description)]);
                    $message = '<div class="alert alert-success">Experience added successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error adding experience.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['edit_experience'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            $job_title = trim($_POST['job_title'] ?? '');
            $company = trim($_POST['company'] ?? '');
            $start_date = trim($_POST['start_date'] ?? '');
            $end_date = trim($_POST['end_date'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            if (empty($job_title) || empty($company) || empty($start_date)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($job_title) > 255 || strlen($company) > 255) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    $stmt = $pdo->prepare("UPDATE experiences SET job_title = ?, company = ?, start_date = ?, end_date = ?, description = ? WHERE id = ?");
                    $stmt->execute([htmlspecialchars($job_title), htmlspecialchars($company), $start_date, $end_date, htmlspecialchars($description), $id]);
                    $message = '<div class="alert alert-success">Experience updated successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error updating experience.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['delete_experience'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM experiences WHERE id = ?");
                $stmt->execute([$id]);
                $message = '<div class="alert alert-success">Experience deleted successfully!</div>';
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error deleting experience.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch experiences
$stmt = $pdo->query("SELECT * FROM experiences ORDER BY id DESC");
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Manage Experience</h1>
    <?php echo $message; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addExperienceModal">Add Experience</button>
    <table class="table">
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Company</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($experiences as $experience): ?>
                <tr>
                    <td><?php echo htmlspecialchars($experience['job_title']); ?></td>
                    <td><?php echo htmlspecialchars($experience['company']); ?></td>
                    <td><?php echo htmlspecialchars($experience['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($experience['end_date']); ?></td>
                    <td><?php echo htmlspecialchars(substr($experience['description'], 0, 50) . '...'); ?></td>
                    <td>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editExperienceModal" 
                                data-id="<?php echo htmlspecialchars($experience['id']); ?>"
                                data-job_title="<?php echo htmlspecialchars($experience['job_title']); ?>"
                                data-company="<?php echo htmlspecialchars($experience['company']); ?>"
                                data-start_date="<?php echo htmlspecialchars($experience['start_date']); ?>"
                                data-end_date="<?php echo htmlspecialchars($experience['end_date']); ?>"
                                data-description="<?php echo htmlspecialchars($experience['description']); ?>">Edit</button>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($experience['id']); ?>">
                                <button type="submit" name="delete_experience" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Experience Modal -->
<div class="modal fade" id="addExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="job_title" class="form-label">Job Title</label>
                        <input type="text" class="form-control" id="job_title" name="job_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="company" class="form-label">Company</label>
                        <input type="text" class="form-control" id="company" name="company" required>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_experience" class="btn btn-primary">Add Experience</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Experience Modal -->
<div class="modal fade" id="editExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="id" id="edit_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_job_title" class="form-label">Job Title</label>
                        <input type="text" class="form-control" id="edit_job_title" name="job_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_company" class="form-label">Company</label>
                        <input type="text" class="form-control" id="edit_company" name="company" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="edit_start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="edit_end_date" name="end_date">
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_experience" class="btn btn-primary">Update Experience</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editExperienceModal').addEventListener('show.bs.modal', function(e) {
    const button = e.relatedTarget;
    document.getElementById('edit_id').value = button.dataset.id;
    document.getElementById('edit_job_title').value = button.dataset.job_title;
    document.getElementById('edit_company').value = button.dataset.company;
    document.getElementById('edit_start_date').value = button.dataset.start_date;
    document.getElementById('edit_end_date').value = button.dataset.end_date;
    document.getElementById('edit_description').value = button.dataset.description;
});
</script>

<?php include '../includes/footer.php'; ?>
