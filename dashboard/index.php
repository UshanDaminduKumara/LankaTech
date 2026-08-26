
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<?php include 'includes/header.php'; ?>

    <?php include 'includes/sidebar.php'; ?>

    <!-- PAGE CONTENT -->
    <div id="page-content-wrapper">
        
        <?php include 'includes/topbar.php'; ?>

        <!-- 📄 DYNAMIC CONTENT AREA (AJAX LOADS FILES HERE) -->
        <div class="container-fluid p-4" id="main-content">
            <!-- Content will be injected here automatically by jQuery AJAX -->
        </div>

    </div>

<?php include 'includes/footer.php'; ?>