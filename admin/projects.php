<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage Projects';
include '../includes/header.php';
include '../includes/config.php';

$message = '';
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_project'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $tech_stack = trim($_POST['tech_stack'] ?? '');
            $github_link = trim($_POST['github_link'] ?? '');
            $images = $_FILES['images'] ?? null;

            if (empty($title) || empty($description)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($title) > 255 || strlen($description) > 5000) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    // Insert project first
                    $stmt = $pdo->prepare("INSERT INTO projects (title, description, tech_stack, github_link) VALUES (?, ?, ?, ?)");
                    $stmt->execute([htmlspecialchars($title), htmlspecialchars($description), htmlspecialchars($tech_stack), htmlspecialchars($github_link)]);
                    $projectId = $pdo->lastInsertId();

                    // Handle multiple images
                    try {
                        if ($images && !empty($images['name'][0])) {
                            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                            foreach ($images['name'] as $key => $imageName) {
                                if ($images['error'][$key] === UPLOAD_ERR_OK) {
                                    $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                                    if (in_array($ext, $allowed)) {
                                        $newName = 'project_' . $projectId . '_' . time() . '_' . $key . '.' . $ext;
                                        move_uploaded_file($images['tmp_name'][$key], '../assets/images/' . $newName);
                                        $stmt = $pdo->prepare("INSERT INTO project_images (project_id, image_path) VALUES (?, ?)");
                                        $stmt->execute([$projectId, $newName]);
                                    }
                                }
                            }
                        }
                    } catch (Exception $e) {
                        // Log error but don't fail project creation
                        error_log('Error adding project images: ' . $e->getMessage());
                    }
                    $message = '<div class="alert alert-success">Project added successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error adding project.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['edit_project'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $tech_stack = trim($_POST['tech_stack'] ?? '');
            $github_link = trim($_POST['github_link'] ?? '');
            $images = $_FILES['edit_images'] ?? null;

            if (empty($title) || empty($description)) {
                $message = '<div class="alert alert-danger">Please fill all required fields.</div>';
            } elseif (strlen($title) > 255 || strlen($description) > 5000) {
                $message = '<div class="alert alert-danger">Text fields too long.</div>';
            } else {
                try {
                    $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, tech_stack = ?, github_link = ? WHERE id = ?");
                    $stmt->execute([htmlspecialchars($title), htmlspecialchars($description), htmlspecialchars($tech_stack), htmlspecialchars($github_link), $id]);

                    // Handle multiple images for edit (replace existing)
                    if ($images && !empty($images['name'][0])) {
                        // Delete existing images
                        $stmt = $pdo->prepare("SELECT image_path FROM project_images WHERE project_id = ?");
                        $stmt->execute([$id]);
                        $existingImages = $stmt->fetchAll(PDO::FETCH_COLUMN);
                        foreach ($existingImages as $img) {
                            if (file_exists('../assets/images/' . $img)) {
                                unlink('../assets/images/' . $img);
                            }
                        }
                        $stmt = $pdo->prepare("DELETE FROM project_images WHERE project_id = ?");
                        $stmt->execute([$id]);

                        // Add new images
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        foreach ($images['name'] as $key => $imageName) {
                            if ($images['error'][$key] === UPLOAD_ERR_OK) {
                                $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
                                if (in_array($ext, $allowed)) {
                                    $newName = 'project_' . $id . '_' . time() . '_' . $key . '.' . $ext;
                                    move_uploaded_file($images['tmp_name'][$key], '../assets/images/' . $newName);
                                    $stmt = $pdo->prepare("INSERT INTO project_images (project_id, image_path) VALUES (?, ?)");
                                    $stmt->execute([$id, $newName]);
                                }
                            }
                        }
                    }
                    $message = '<div class="alert alert-success">Project updated successfully!</div>';
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error updating project.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['delete_project'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            try {
                // Delete associated images from filesystem and database
                $stmt = $pdo->prepare("SELECT image_path FROM project_images WHERE project_id = ?");
                $stmt->execute([$id]);
                $existingImages = $stmt->fetchAll(PDO::FETCH_COLUMN);
                foreach ($existingImages as $img) {
                    if (file_exists('../assets/images/' . $img)) {
                        unlink('../assets/images/' . $img);
                    }
                }
                $stmt = $pdo->prepare("DELETE FROM project_images WHERE project_id = ?");
                $stmt->execute([$id]);

                // Delete project
                $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
                $stmt->execute([$id]);
                $message = '<div class="alert alert-success">Project deleted successfully!</div>';
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error deleting project.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch projects with images
$stmt = $pdo->query("SELECT p.*, GROUP_CONCAT(pi.image_path) as images FROM projects p LEFT JOIN project_images pi ON p.id = pi.project_id GROUP BY p.id ORDER BY p.id DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">My Projects</h1>
                <p class="lead">Showcasing my latest work and innovative solutions</p>
            </div>
        </div>
    </div>
</section>
?>

<div class="container">
    <h1>Manage Projects</h1>
    <?php echo $message; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addProjectModal">Add Project</button>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Tech Stack</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $project): ?>
                <tr>
                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                    <td><?php echo htmlspecialchars(substr($project['description'], 0, 50) . '...'); ?></td>
                    <td><?php echo htmlspecialchars($project['tech_stack']); ?></td>
                    <td>
                        <?php
                        $imageList = [];
                        if (!empty($project['images'])) {
                            $imageList = explode(',', $project['images']);
                        } elseif (!empty($project['image'])) {
                            $imageList = [$project['image']];
                        }
                        if (count($imageList) > 0):
                        ?>
                        <div class="d-flex flex-wrap gap-1">
                            <?php foreach ($imageList as $img): ?>
                                <img src="../assets/images/<?php echo htmlspecialchars($img); ?>" width="80" height="60" style="object-fit: cover; border: 1px solid #ddd;" alt="Project" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="../assets/images/<?php echo htmlspecialchars($img); ?>">
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <span class="text-muted">No images</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editProjectModal" 
                                data-id="<?php echo htmlspecialchars($project['id']); ?>"
                                data-title="<?php echo htmlspecialchars($project['title']); ?>"
                                data-description="<?php echo htmlspecialchars($project['description']); ?>"
                                data-tech_stack="<?php echo htmlspecialchars($project['tech_stack']); ?>"
                                data-github_link="<?php echo htmlspecialchars($project['github_link']); ?>">Edit</button>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($project['id']); ?>">
                                <button type="submit" name="delete_project" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Project Modal -->
<div class="modal fade" id="addProjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Project</h5>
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
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="tech_stack" class="form-label">Tech Stack</label>
                        <input type="text" class="form-control" id="tech_stack" name="tech_stack" required>
                    </div>
                    <div class="mb-3">
                        <label for="github_link" class="form-label">GitHub Link</label>
                        <input type="url" class="form-control" id="github_link" name="github_link" required>
                    </div>
                    <div class="mb-3">
                        <label for="images" class="form-label">Images (Multiple)</label>
                        <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_project" class="btn btn-primary">Add Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="id" id="edit_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_tech_stack" class="form-label">Tech Stack</label>
                        <input type="text" class="form-control" id="edit_tech_stack" name="tech_stack" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_github_link" class="form-label">GitHub Link</label>
                        <input type="url" class="form-control" id="edit_github_link" name="github_link" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_images" class="form-label">Images (Multiple - will replace existing)</label>
                        <input type="file" class="form-control" id="edit_images" name="edit_images[]" accept="image/*" multiple>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_project" class="btn btn-primary">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editProjectModal').addEventListener('show.bs.modal', function(e) {
    const button = e.relatedTarget;
    document.getElementById('edit_id').value = button.dataset.id;
    document.getElementById('edit_title').value = button.dataset.title;
    document.getElementById('edit_description').value = button.dataset.description;
    document.getElementById('edit_tech_stack').value = button.dataset.tech_stack;
    document.getElementById('edit_github_link').value = button.dataset.github_link;
});
</script>

<?php include '../includes/footer.php'; ?>
