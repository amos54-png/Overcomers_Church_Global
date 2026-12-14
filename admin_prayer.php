<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }

if(isset($_GET['done'])){
    $id = intval($_GET['done']);
    $conn->query("UPDATE prayer_requests SET status='prayed' WHERE id=$id");
    header("Location: admin-prayer.php");
    exit();
}
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM prayer_requests WHERE id=$id");
    header("Location: admin-prayer.php");
    exit();
}

$prayers = $conn->query("SELECT * FROM prayer_requests ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Prayer Requests | Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="container">
    <h1>Prayer Requests</h1>
    <a href="admin.php" class="btn">← Back to Dashboard</a>
    <hr>

    <?php if($prayers && $prayers->num_rows > 0){ ?>
        <?php while($row = $prayers->fetch_assoc()){ ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['name']); ?> <small>[<?php echo $row['status']; ?>]</small></h3>
                <small>Phone: <?php echo htmlspecialchars($row['phone']); ?> | <?php echo date('d M Y', strtotime($row['created_at'])); ?></small>
                <p><?php echo nl2br(htmlspecialchars($row['request'])); ?></p>
                <?php if($row['status'] == 'new'){ ?>
                    <a href="admin-prayer.php?done=<?php echo $row['id']; ?>" class="btn">Mark as Prayed</a>
                <?php } ?>
                <a href="admin-prayer.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this request?')" class="btn">Delete</a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No prayer requests yet.</p>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>
</body>
</html>