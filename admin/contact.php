<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Manage Contact';
include '../includes/header.php';
include '../includes/config.php';

$message = '';
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $message = '<div class="alert alert-danger">Security validation failed. Please try again.</div>';
    } else {
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $github = trim($_POST['github'] ?? '');
        $linkedin = trim($_POST['linkedin'] ?? '');
        
        if (empty($email) || empty($phone)) {
            $message = '<div class="alert alert-danger">Email and phone are required.</div>';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = '<div class="alert alert-danger">Invalid email format.</div>';
        } elseif (strlen($email) > 255 || strlen($phone) > 20 || strlen($github) > 255 || strlen($linkedin) > 255) {
            $message = '<div class="alert alert-danger">Input fields too long.</div>';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE contacts SET email = ?, phone = ?, github = ?, linkedin = ? WHERE id = 1");
                $stmt->execute([
                    htmlspecialchars($email),
                    htmlspecialchars($phone),
                    htmlspecialchars($github),
                    htmlspecialchars($linkedin)
                ]);
                $message = '<div class="alert alert-success">Contact information updated successfully!</div>';
            } catch (Exception $e) {
                $message = '<div class="alert alert-danger">Error updating contact information.</div>';
                error_log($e->getMessage());
            }
        }
    }
}

// Fetch contact data
$stmt = $pdo->query("SELECT * FROM contacts LIMIT 1");
$contact = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Manage Contact Information</h1>
    <?php echo $message; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($contact['email'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($contact['phone'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label for="github" class="form-label">GitHub</label>
            <input type="url" class="form-control" id="github" name="github" value="<?php echo htmlspecialchars($contact['github'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label for="linkedin" class="form-label">LinkedIn</label>
            <input type="url" class="form-control" id="linkedin" name="linkedin" value="<?php echo htmlspecialchars($contact['linkedin'] ?? ''); ?>">
        </div>
        <button type="submit" class="btn btn-primary">Update Contact</button>
    </form>

    <h2 class="mt-5">Received Messages</h2>
    <?php
    // Fetch messages data
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <?php if (count($messages) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['message']); ?></td>
                            <td><?php echo $msg['created_at']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No messages received yet.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
