            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>ITBI Monitoring</h5>
                    <p class="text-muted">Sistem Monitoring Proposal & Skripsi</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($base_url) ? $base_url : '/itbi-monitoring2'; ?>" class="text-decoration-none text-muted">Beranda</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : '/itbi-monitoring2'; ?>/login.php" class="text-decoration-none text-muted">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <p class="text-muted">
                        <i class="fas fa-envelope"></i> info@itbi.ac.id<br>
                        <i class="fas fa-phone"></i> (021) XXXX-XXXX
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> ITBI Monitoring. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (opsional) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo isset($base_url) ? $base_url : '/itbi-monitoring2'; ?>/assets/js/main.js"></script>
    
    <!-- Alert dismissal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
