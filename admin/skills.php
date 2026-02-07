<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage Skills';
include '../includes/header.php';
include '../includes/config.php';

function getFullLevel($short) {
    $map = [
        'Basic' => 'Basic: You understand the fundamentals and can perform simple tasks, may need guidance.',
        'Intermediate' => 'Intermediate: You can work independently on most tasks, understand best practices, and solve common issues.',
        'Professional / Advanced' => 'Professional / Advanced: You have deep expertise, can handle complex problems, and mentor others.'
    ];
    return $map[$short] ?? $short;
}

function getShortLevel($full) {
    $map = [
        'Basic: You understand the fundamentals and can perform simple tasks, may need guidance.' => 'Basic',
        'Intermediate: You can work independently on most tasks, understand best practices, and solve common issues.' => 'Intermediate',
        'Professional / Advanced: You have deep expertise, can handle complex problems, and mentor others.' => 'Professional / Advanced'
    ];
    return $map[$full] ?? $full;
}
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">My Skills</h1>
                <p class="lead">Showcasing my expertise and technical abilities</p>
            </div>
        </div>
    </div>
</section>

<?php
$message = '';
// Handle success messages from redirects
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'added':
            $message = '<div class="alert alert-success">Skill added successfully!</div>';
            break;
        case 'updated':
            $message = '<div class="alert alert-success">Skill updated successfully!</div>';
            break;
        case 'deleted':
            $message = '<div class="alert alert-success">Skill deleted successfully!</div>';
            break;
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_skill'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $name = trim($_POST['name'] ?? '');
            $level = trim($_POST['level'] ?? '');
            $valid_levels = ['Basic', 'Intermediate', 'Professional / Advanced'];

            if (empty($name) || !in_array($level, $valid_levels)) {
                $message = '<div class="alert alert-danger">Invalid input. Name is required and level must be one of: Basic, Intermediate, Professional / Advanced.</div>';
            } elseif (strlen($name) > 255) {
                $message = '<div class="alert alert-danger">Skill name too long (max 255 characters).</div>';
            } else {
                try {
                    $category = trim($_POST['category'] ?? '');
                    $stmt = $pdo->prepare("INSERT INTO skills (name, level, category) VALUES (?, ?, ?)");
                    $stmt->execute([htmlspecialchars($name), $level, htmlspecialchars($category)]);
                    header('Location: skills.php?message=added');
                    exit;
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error adding skill.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['edit_skill'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $level = trim($_POST['level'] ?? '');
            $valid_levels = ['Basic', 'Intermediate', 'Professional / Advanced'];

            if (empty($name) || !in_array($level, $valid_levels)) {
                $message = '<div class="alert alert-danger">Invalid input. Name is required and level must be one of: Basic, Intermediate, Professional / Advanced.</div>';
            } elseif (strlen($name) > 255) {
                $message = '<div class="alert alert-danger">Skill name too long (max 255 characters).</div>';
            } else {
                try {
                    $category = trim($_POST['category'] ?? '');
                    $stmt = $pdo->prepare("UPDATE skills SET name = ?, level = ?, category = ? WHERE id = ?");
                    $stmt->execute([htmlspecialchars($name), $level, htmlspecialchars($category), $id]);
                    header('Location: skills.php?message=updated');
                    exit;
                } catch (Exception $e) {
                    $message = '<div class="alert alert-danger">Error updating skill.</div>';
                    error_log($e->getMessage());
                }
            }
        }
    } elseif (isset($_POST['delete_skill'])) {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
        } else {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
                $stmt->execute([$id]);
                header('Location: skills.php?message=deleted');
                exit;
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error deleting skill.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY id DESC");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Manage Skills</h1>
    <?php echo $message; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addSkillModal">Add Skill</button>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Level</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($skills as $skill): ?>
                <tr>
                    <td><?php echo htmlspecialchars($skill['name']); ?></td>
                    <td><?php echo htmlspecialchars($skill['category'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($skill['level']); ?></td>
                    <td>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editSkillModal"
                                data-id="<?php echo htmlspecialchars($skill['id']); ?>"
                                data-name="<?php echo htmlspecialchars($skill['name']); ?>"
                                data-category="<?php echo htmlspecialchars($skill['category'] ?? ''); ?>"
                                data-level="<?php echo htmlspecialchars($skill['level']); ?>">Edit</button>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($skill['id']); ?>">
                                <button type="submit" name="delete_skill" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Skill Modal -->
<div class="modal fade" id="addSkillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Skill Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-control" id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="Soft Skills">Soft Skills</option>
                            <option value="Programming and Development">Programming and Development</option>
                            <option value="Technical & IT Support Skills">Technical & IT Support Skills</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="level" class="form-label">Level</label>
                        <select class="form-control" id="level" name="level" required>
                            <option value="">Select Level</option>
                            <option value="Basic">Basic</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Professional / Advanced">Professional / Advanced</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_skill" class="btn btn-primary">Add Skill</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Edit Skill Modal -->
<div class="modal fade" id="editSkillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="id" id="edit_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Skill Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category" class="form-label">Category</label>
                        <select class="form-control" id="edit_category" name="category">
                            <option value="">Select Category</option>
                            <option value="Soft Skills">Soft Skills</option>
                            <option value="Programming and Development">Programming and Development</option>
                            <option value="Technical & IT Support Skills">Technical & IT Support Skills</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_level" class="form-label">Level</label>
                        <select class="form-control" id="edit_level" name="level" required>
                            <option value="">Select Level</option>
                            <option value="Basic">Basic</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Professional / Advanced">Professional / Advanced</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="edit_skill" class="btn btn-primary">Update Skill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editSkillModal').addEventListener('show.bs.modal', function(e) {
    const button = e.relatedTarget;
    document.getElementById('edit_id').value = button.dataset.id;
    document.getElementById('edit_name').value = button.dataset.name;
    document.getElementById('edit_category').value = button.dataset.category;
    document.getElementById('edit_level').value = button.dataset.level;
});
</script>

<?php include '../includes/footer.php'; ?>
