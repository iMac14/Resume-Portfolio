<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Admin Dashboard';
include '../includes/header.php';
include '../includes/config.php';

$userName = "Admin User";

// Get number of projects
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM projects");
    $projectCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (Exception $e) {
    $projectCount = 0;
    error_log("Error fetching projects: " . $e->getMessage());
}

// Get number of messages
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM messages");
    $messageCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (Exception $e) {
    $messageCount = 0;
    error_log("Error fetching messages: " . $e->getMessage());
}

// Get number of skills
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM skills");
    $skillCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (Exception $e) {
    $skillCount = 0;
    error_log("Error fetching skills: " . $e->getMessage());
}

// Get number of experiences
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM experiences");
    $experienceCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (Exception $e) {
    $experienceCount = 0;
    error_log("Error fetching experiences: " . $e->getMessage());
}

// Get number of certificates
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM certificates");
    $certificateCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (Exception $e) {
    $certificateCount = 0;
    error_log("Error fetching certificates: " . $e->getMessage());
}

$stats = [
    'projects' => $projectCount,
    'messages' => $messageCount,
    'skills' => $skillCount,
    'experiences' => $experienceCount,
    'certificates' => $certificateCount
];
?>

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Admin Dashboard</h1>
                <p class="lead">Manage your portfolio content and monitor site statistics</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <h1>Dashboard</h1>

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
                <span data-feather="calendar"></span> This week
            </button>
        </div>
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($userName); ?>!</h2>

    <!-- Stats Cards -->
    <div class="dashboard-cards">
        <div class="card hover-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-folder me-2" style="color: var(--primary);"></i>Projects</h5>
                <p class="card-text display-6"><?php echo $stats['projects']; ?></p>
            </div>
        </div>
        <div class="card hover-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-envelope me-2" style="color: var(--accent);"></i>Messages</h5>
                <p class="card-text display-6"><?php echo $stats['messages']; ?></p>
            </div>
        </div>
        <div class="card hover-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-code-branch me-2" style="color: #10B981;"></i>Skills</h5>
                <p class="card-text display-6"><?php echo $stats['skills']; ?></p>
            </div>
        </div>
        <div class="card hover-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-briefcase me-2" style="color: #F59E0B;"></i>Experience</h5>
                <p class="card-text display-6"><?php echo $stats['experiences']; ?></p>
            </div>
        </div>
        <div class="card hover-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-certificate me-2" style="color: #8B5CF6;"></i>Certificates</h5>
                <p class="card-text display-6"><?php echo $stats['certificates']; ?></p>
            </div>
        </div>
    </div>

    <!-- Placeholder for Chart -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">Analytics Overview</div>
                <div class="card-body">
                    <canvas id="myChart"></canvas> <!-- Integrate Chart.js for real charts -->
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sample chart (replace with real data)
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr'],
            datasets: [{
                label: 'Revenue',
                data: [12000, 19000, 3000, 5000],
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        }
    });
</script>

<?php include '../includes/footer.php'; ?>

