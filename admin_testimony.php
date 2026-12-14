<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }

if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    $conn->query("UPDATE testimonies SET status='approved' WHERE id=$id");
    header("Location: admin-testimony.php");
    exit();
}
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM testimonies WHERE id=$id");
    header("Location: admin-testimony.php");
    exit();
}

$testimonies = $conn->query("SELECT * FROM testimonies ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Testimonies | Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="container">
    <h1>Manage Testimonies</h1>
    <a href="admin.php" class="btn">← Back to Dashboard</a>
    <hr>

    <?php if($testimonies && $testimonies->num_rows > 0){ ?>
        <?php while($row = $testimonies->fetch_assoc()){ ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['title']); ?> <small>[<?php echo $row['status']; ?>]</small></h3>
                <small>By <?php echo htmlspecialchars($row['name']); ?> | <?php echo date('d M Y', strtotime($row['created_at'])); ?></small>
                <p><?php echo nl2br(htmlspecialchars($row['testimony'])); ?></p>
                <?php if($row['status'] == 'pending'){ ?>
                    <a href="admin-testimony.php?approve=<?php echo $row['id']; ?>" class="btn">Approve</a>
                <?php } ?>
                <a href="admin-testimony.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this testimony?')" class="btn">Delete</a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No testimonies yet.</p>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>
</body>
</html>