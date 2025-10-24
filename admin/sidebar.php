<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="manage_moments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_moments.php' ? 'active' : '' ?>">
        <i class="fas fa-home"></i> Wedding Moments
    </a>
    <a href="manage_our_work.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_our_work.php' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Our Work
    </a>
    <a href="wedding_inquiries.php" class="<?= basename($_SERVER['PHP_SELF']) == 'wedding_inquiries.php' ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i> Wedding Inquiries
    </a>
    <a href="logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<style>
    .sidebar {
        width: 220px;
        background: #343a40;
        color: #fff;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        padding-top: 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.3rem;
        border-bottom: 1px solid #495057;
        padding-bottom: 10px;
    }

    .sidebar a {
        color: #fff;
        text-decoration: none;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #495057;
        transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
        background: #007bff;
    }

    .sidebar a i {
        margin-right: 10px;
    }

    .main-content {
        margin-left: 220px; /* leave space for sidebar */
        padding: 20px;
    }
</style>
