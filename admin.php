<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

// Counts
$scrolls = $conn->query("SELECT COUNT(*) as c FROM scrolls")->fetch_assoc()['c'];
$testimonies = $conn->query("SELECT COUNT(*) as c FROM testimonies WHERE status='pending'")->fetch_assoc()['c'];
$prayers = $conn->query("SELECT COUNT(*) as c FROM prayer_requests WHERE status='new'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Overcomers Church Global</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="page-header">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h1>
    <p>Admin Dashboard - Overcomers Church Global</p>
    <a href="logout.php" class="btn">Logout</a>
</section>

<section class="container">
    <div class="admin-grid">
        <div class="card">
            <h2>📜 Scrolls</h2>
            <p>Total: <?php echo $scrolls; ?></p>
            <a href="admin-scroll.php" class="btn">Manage Scrolls</a>
        </div>

        <div class="card">
            <h2>🙌 Testimonies</h2>
            <p>Pending: <?php echo $testimonies; ?></p>
            <a href="admin-testimony.php" class="btn">Manage Testimonies</a>
        </div>

        <div class="card">
            <h2>🙏 Prayer Requests</h2>
            <p>New: <?php echo $prayers; ?></p>
            <a href="admin-prayer.php" class="btn">Manage Prayers</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>