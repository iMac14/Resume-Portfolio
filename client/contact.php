<?php
$page_title = 'Contact';
include '../includes/header.php';
include '../includes/config.php';

// Fetch contact data
try {
    $stmt = $pdo->query("SELECT * FROM contacts LIMIT 1");
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Contact Query Error: " . $e->getMessage());
    $contact = [];
}

// Handle messages
$message = '';
$messageType = 'info';

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = '<i class="fas fa-check-circle me-2"></i>Message sent successfully! I will get back to you soon.';
    $messageType = 'success';
} elseif (isset($_GET['error'])) {
    $errors = [
        '1' => 'Please fill in all fields.',
        '2' => 'Please enter a valid email address.',
        '3' => 'An error occurred while sending your message. Please try again.'
    ];
    $message = '<i class="fas fa-exclamation-circle me-2"></i>' . ($errors[$_GET['error']] ?? 'An error occurred.');
    $messageType = 'danger';
}
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Get In Touch</h1>
                <p class="lead text-muted">Let's connect and collaborate on exciting projects</p>
            </div>
        </div>
    </div>
</section>

<?php if ($message): ?>
<div class="container mt-4">
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Contact Info Card -->
        <div class="col-lg-5" data-aos="fade-right">
            <div class="card hover-card h-100">
                <div class="card-body p-5">
                    <h3 class="card-title mb-4">
                        <i class="fas fa-info-circle" style="color: var(--primary);"></i> Contact Information
                    </h3>
                    
                    <div class="mb-4">
                        <p class="text-muted mb-1">
                            <i class="fas fa-envelope me-3" style="color: var(--primary); width: 20px;"></i>Email
                        </p>
                        <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="d-block ms-4 text-white text-decoration-none">
                            <?php echo htmlspecialchars($contact['email']); ?>
                        </a>
                    </div>

                    <div class="mb-4">
                        <p class="text-muted mb-1">
                            <i class="fas fa-phone me-3" style="color: var(--primary); width: 20px;"></i>Phone
                        </p>
                        <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" class="d-block ms-4 text-white text-decoration-none">
                            <?php echo htmlspecialchars($contact['phone']); ?>
                        </a>
                    </div>

                    <div class="mb-4">
                        <p class="text-muted mb-2">
                            <i class="fab fa-github me-3" style="color: var(--primary); width: 20px;"></i>GitHub
                        </p>
                        <a href="<?php echo htmlspecialchars($contact['github']); ?>" target="_blank" rel="noopener noreferrer" class="d-block ms-4 text-white text-decoration-none small">
                            <?php echo htmlspecialchars($contact['github']); ?>
                        </a>
                    </div>

                    <?php if ($contact['linkedin']): ?>
                    <div class="mb-4">
                        <p class="text-muted mb-2">
                            <i class="fab fa-linkedin me-3" style="color: var(--primary); width: 20px;"></i>LinkedIn
                        </p>
                        <a href="<?php echo htmlspecialchars($contact['linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="d-block ms-4 text-white text-decoration-none small">
                            <?php echo htmlspecialchars($contact['linkedin']); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Message Form Card -->
        <div class="col-lg-7" data-aos="fade-left">
            <div class="card hover-card h-100">
                <div class="card-body p-5">
                    <h3 class="card-title mb-4">
                        <i class="fas fa-paper-plane" style="color: var(--accent);"></i> Send a Message
                    </h3>
                    <form action="send_message.php" method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fas fa-user me-2" style="color: var(--primary);"></i>Name
                            </label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Your Name" maxlength="255">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-2" style="color: var(--primary);"></i>Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="your@email.com" maxlength="255">
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label fw-semibold">
                                <i class="fas fa-comment me-2" style="color: var(--primary);"></i>Message
                            </label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Write your message here..." maxlength="5000"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
