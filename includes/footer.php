<footer class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <h5 class="fw-bold text-white mb-3">Mark Andrew M. Gregorio</h5>
                    <p class="text-muted">Full-stack developer passionate about creating beautiful and functional web applications.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold text-white mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-2" style="color: var(--primary);"></i>Home</a></li>
                        <li><a href="projects.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-2" style="color: var(--primary);"></i>Projects</a></li>
                        <li><a href="experience.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-2" style="color: var(--primary);"></i>Experience</a></li>
                        <li><a href="contact.php" class="text-muted text-decoration-none"><i class="fas fa-chevron-right me-2" style="color: var(--primary);"></i>Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold text-white mb-3">Follow Me</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-muted text-decoration-none" title="GitHub"><i class="fab fa-github fa-lg"></i></a>
                        <a href="#" class="text-muted text-decoration-none" title="LinkedIn"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="text-muted text-decoration-none" title="Twitter"><i class="fab fa-twitter fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <div class="divider"></div>
            <div class="text-center">
                <p class="text-muted mb-0">&copy; 2024 Mark Andrew M. Gregorio. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <?php 
        $isAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
        $isClient = strpos($_SERVER['SCRIPT_NAME'], '/client/') !== false;
        $assetPrefix = ($isAdmin || $isClient) ? '../' : '';
    ?>
    <script src="<?php echo $assetPrefix; ?>assets/js/script.js"></script>
    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
