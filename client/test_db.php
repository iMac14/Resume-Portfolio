<?php
include '../includes/config.php';

try {
    // Test database connection
    echo "Database connection successful.<br>";

    // Test admin query
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        echo "Admin found.<br>";
        if (password_verify('admin123', $admin['password'])) {
            echo "Password is correct.<br>";
        } else {
            echo "Password is incorrect.<br>";
        }
    } else {
        echo "Admin not found.<br>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
