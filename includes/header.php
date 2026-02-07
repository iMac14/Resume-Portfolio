<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - <?php echo isset($page_title) ? $page_title : 'Home'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@next/dist/aos.css" rel="stylesheet" />
    <?php 
        $isAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        $isClient = strpos($_SERVER['SCRIPT_NAME'], '/client/') !== false;
        $assetPrefix = ($isAdmin || $isClient) ? '../' : '';
        // Navigation prefix - for public pages
        $navPrefix = $isClient ? '' : 'client/';
        // Admin nav prefix
        $adminPrefix = $isClient ? '../admin/' : 'admin/';
    ?>
    <link rel="stylesheet" href="<?php echo $assetPrefix; ?>assets/css/style.css">
    <?php if ($isAdmin): ?>
        <link rel="stylesheet" href="../assets/css/admin.css">
    <?php endif; ?>
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body<?php if ($isAdmin): ?> class="admin-body"<?php endif; ?>>
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="<?php echo $isAdmin ? 'index.php' : $navPrefix . 'index.php'; ?>">
                <i class="fas fa-code me-2" style="color: var(--primary);"></i>Mark Andrew M. Gregorio
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'index.php' : '../admin/index.php'; ?>"><i class="fas fa-chart-line me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'about.php' : '../admin/about.php'; ?>"><i class="fas fa-user me-1"></i>About Me</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'projects.php' : '../admin/projects.php'; ?>"><i class="fas fa-folder me-1"></i>Projects</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'certificates.php' : '../admin/certificates.php'; ?>"><i class="fas fa-certificate me-1"></i>Certificates</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'skills.php' : '../admin/skills.php'; ?>"><i class="fas fa-code-branch me-1"></i>Skills</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'experience.php' : '../admin/experience.php'; ?>"><i class="fas fa-briefcase me-1"></i>Experience</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $isAdmin ? 'contact.php' : '../admin/contact.php'; ?>"><i class="fas fa-envelope me-1"></i>Messages</a></li>
                        <li class="nav-item"><a class="nav-link text-danger" href="<?php echo $isAdmin ? 'logout.php' : '../admin/logout.php'; ?>"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $navPrefix; ?>index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $navPrefix; ?>projects.php"><i class="fas fa-folder me-1"></i>Projects</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $navPrefix; ?>certificates.php"><i class="fas fa-certificate me-1"></i>Certificates</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $navPrefix; ?>experience.php"><i class="fas fa-briefcase me-1"></i>Experience</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $navPrefix; ?>contact.php"><i class="fas fa-envelope me-1"></i>Contact</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-sm" style="background: linear-gradient(135deg, var(--primary), var(--accent)); color: white; margin-left: 10px;" href="<?php echo $adminPrefix; ?>login.php"><i class="fas fa-sign-in-alt me-1"></i>Admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</body>
</html>
