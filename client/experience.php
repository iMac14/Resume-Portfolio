<?php
$page_title = 'Experience & Skills';
include '../includes/header.php';
include '../includes/config.php';

function getSkillPercentage($level) {
    $map = [
        'Basic' => 33,
        'Intermediate' => 66,
        'Professional / Advanced' => 100
    ];
    // Fallback for numeric levels
    if (is_numeric($level)) {
        $num = (int)$level;
        if ($num <= 33) return 33;
        if ($num <= 66) return 66;
        return 100;
    }
    return $map[$level] ?? 50; // Default to 50% if unknown
}

// Fetch experience data
$experiences = $pdo->query(
    "SELECT * FROM experiences ORDER BY start_date DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Fetch skills data
$skills = $pdo->query(
    "SELECT * FROM skills ORDER BY name ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// Group skills by category
$skillsByCategory = [];
foreach ($skills as $skill) {
    $category = $skill['category'] ?? 'Uncategorized';
    if (!isset($skillsByCategory[$category])) {
        $skillsByCategory[$category] = [];
    }
    $skillsByCategory[$category][] = $skill;
}
?>

<!-- HERO -->
<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-3">Experience & Skills</h1>
        <p class="lead text-muted">My professional journey and technical expertise</p>
    </div>
</section>

<!-- EXPERIENCE -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="section-title">
            <i class="fas fa-briefcase me-3" style="color: var(--primary);"></i>Professional Experience
        </h2>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="timeline">
                <?php foreach ($experiences as $index => $exp): ?>
                    <div class="timeline-item" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h5 class="fw-bold mb-2 text-white">
                                <?php echo htmlspecialchars($exp['job_title']); ?>
                            </h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-building me-2" style="color: var(--accent);"></i>
                                <?php echo htmlspecialchars($exp['company']); ?>
                            </p>
                            <small class="text-muted d-block mb-3">
                                <i class="fas fa-calendar me-2" style="color: var(--primary);"></i>
                                <?php echo date('M Y', strtotime($exp['start_date'])); ?> –
                                <?php echo $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : '<span class="badge bg-primary">Present</span>'; ?>
                            </small>
                            <p class="text-white">
                                <?php echo nl2br(htmlspecialchars($exp['description'])); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="section-title">
            <i class="fas fa-code me-3" style="color: var(--accent);"></i>Technical Skills
        </h2>
    </div>

    <?php foreach ($skillsByCategory as $category => $categorySkills): ?>
        <div class="mb-5">
            <h3 class="text-center mb-4" style="color: var(--primary); font-weight: bold;">
                <?php echo htmlspecialchars($category); ?>
            </h3>
            <div class="row g-4">
                <?php foreach ($categorySkills as $index => $skill): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" style="animation-delay: <?php echo $index * 0.05; ?>s;">
                        <div class="skill-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-semibold text-white">
                                    <?php echo htmlspecialchars($skill['name']); ?>
                                </span>
                                <span class="badge" style="background: linear-gradient(135deg, var(--primary), var(--accent));">
                                    <?php echo htmlspecialchars($skill['level']); ?> (<?php echo getSkillPercentage($skill['level']); ?>%)
                                </span>
                            </div>
                            <div class="progress skill-progress">
                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: <?php echo getSkillPercentage($skill['level']); ?>%"
                                    aria-valuenow="<?php echo getSkillPercentage($skill['level']); ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                ></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php include '../includes/footer.php'; ?>
