<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
        <?php if ($current_page !== 'login.php'): ?>
            <footer class="footer bg-white border-top py-3 mt-auto">
                <div class="container-fluid text-center text-muted small">
                    &copy; <?php echo date("Y"); ?> <strong>Smart Route Management and Scheduling System (SRMSS)</strong>. 
                    Developed for Coursework 01. All rights reserved.
                </div>
            </footer>
        <?php endif; ?>

        <?php if ($current_page !== 'login.php'): ?>
            </div> <!-- Close main content col -->
        </div> <!-- Close row -->
    </div> <!-- Close container-fluid -->
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php if ($current_page === 'dashboard.php'): ?>
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>

    <!-- Custom scripts -->
    <script src="../assets/js/main.js"></script>
</body>
</html>
