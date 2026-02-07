<?php
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        header('Location: contact.php?error=csrf');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    // Validate input
    if (empty($name) || empty($email) || empty($message_text)) {
        header('Location: contact.php?error=1');
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact.php?error=2');
        exit;
    }

    // Additional validation
    if (strlen($name) > 255 || strlen($email) > 255 || strlen($message_text) > 5000) {
        header('Location: contact.php?error=3');
        exit;
    }

    // Save to database with prepared statement
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $message_text]);
        header('Location: contact.php?success=1');
        exit;
    } catch (PDOException $e) {
        error_log("Message Insert Error: " . $e->getMessage());
        header('Location: contact.php?error=3');
        exit;
    }
} else {
    header('Location: contact.php');
    exit;
}
?>
