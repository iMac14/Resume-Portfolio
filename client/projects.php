<?php
$page_title = 'Projects';
include '../includes/header.php';
include '../includes/config.php';

// Fetch projects data with images
$stmt = $pdo->query("SELECT p.*, GROUP_CONCAT(pi.image_path) as images FROM projects p LEFT JOIN project_images pi ON p.id = pi.project_id GROUP BY p.id ORDER BY p.id DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">My Projects</h1>
                <p class="lead text-muted">Showcasing my latest work and innovative solutions</p>
            </div>
        </div>
    </div>
</section>

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <?php foreach ($projects as $project): ?>
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="card h-100 hover-card">
                    <?php
                    $imageList = [];
                    if (!empty($project['images'])) {
                        $imageList = explode(',', $project['images']);
                    } elseif (!empty($project['image'])) {
                        $imageList = [$project['image']];
                    }
                    if (count($imageList) > 1):
                    ?>
                    <div id="carousel-<?php echo $project['id']; ?>" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($imageList as $index => $img): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="../assets/images/<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?php echo $project['id']; ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?php echo $project['id']; ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    <?php elseif (count($imageList) === 1): ?>
                        <img src="../assets/images/<?php echo htmlspecialchars($imageList[0]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($project['title']); ?>">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($project['description']); ?></p>
                        <p class="card-text"><small class="text-muted">
                            <i class="fas fa-tools"></i> <?php echo htmlspecialchars($project['tech_stack']); ?>
                        </small></p>
                        <a href="<?php echo htmlspecialchars($project['github_link']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary w-100">
                            <i class="fab fa-github"></i> View on GitHub
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
