<?php
$page_title = 'Certificates';
include '../includes/header.php';
include '../includes/config.php';

// Fetch certificates data
$stmt = $pdo->query("SELECT * FROM certificates ORDER BY id DESC");
$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-3">My Certificates</h1>
        <p class="lead text-muted">
            Achievements and recognitions that showcase my skills and dedication
        </p>
    </div>
</section>

<!-- Certificates Section -->
<div class="container my-5">
    <div class="row g-4">

        <?php if (empty($certificates)): ?>
            <div class="col-12 text-center">
                <p class="text-muted fs-5">No certificates uploaded yet.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($certificates as $certificate): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="card certificate-card h-100 shadow-sm">
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <img 
                            src="../assets/images/<?php echo htmlspecialchars($certificate['image']); ?>" 
                            class="card-img-top"
                            alt="<?php echo htmlspecialchars($certificate['title']); ?>"
                            style="height: 100%; object-fit: cover;"
                            data-bs-toggle="modal"
                            data-bs-target="#certModal<?php echo $certificate['id']; ?>"
                            role="button"
                            style="cursor: pointer;"
                        >
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                             style="background: rgba(6, 182, 212, 0.7); opacity: 0; transition: opacity 0.3s ease;"
                             onmouseover="this.style.opacity = '1';"
                             onmouseout="this.style.opacity = '0';">
                            <i class="fas fa-expand text-white" style="font-size: 2rem;"></i>
                        </div>
                    </div>

                    <div class="card-body text-center">
                        <h5 class="card-title fw-semibold">
                            <?php echo htmlspecialchars($certificate['title']); ?>
                        </h5>
                        <p class="card-text text-muted mb-0">
                            <i class="fas fa-award" style="color: var(--primary);"></i> 
                            <?php echo htmlspecialchars($certificate['issuer']); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modal Preview -->
            <div class="modal fade" id="certModal<?php echo $certificate['id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="background: rgba(30, 41, 59, 0.95); border: 1px solid rgba(6, 182, 212, 0.2);">
                        <div class="modal-header" style="border-bottom: 1px solid rgba(6, 182, 212, 0.2);">
                            <h5 class="modal-title text-white">
                                <i class="fas fa-certificate" style="color: var(--primary); margin-right: 10px;"></i>
                                <?php echo htmlspecialchars($certificate['title']); ?>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img 
                                src="../assets/images/<?php echo htmlspecialchars($certificate['image']); ?>" 
                                class="img-fluid rounded"
                                alt="Certificate Preview"
                            >
                            <p class="mt-3 text-muted">
                                <strong class="text-white">Issued by:</strong> <?php echo htmlspecialchars($certificate['issuer']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
