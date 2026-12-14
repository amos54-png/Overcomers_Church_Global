<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_scroll'])){
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $content = $conn->real_escape_string($_POST['content']);
    if($conn->query("INSERT INTO scrolls (title, author, content) VALUES ('$title', '$author', '$content')")){
        $message = "Scroll published successfully!";
    }
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM scrolls WHERE id=$id");
    header("Location: admin-scroll.php");
    exit();
}

$scrolls = $conn->query("SELECT * FROM scrolls ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Scrolls | Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="container">
    <h1>Manage Scrolls</h1>
    <a href="admin.php" class="btn">← Back to Dashboard</a>
    <?php if($message != ""){ echo '<p class="success">'.$message.'</p>'; } ?>

    <form method="POST" class="form-box">
        <h2>Add New Scroll</h2>
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Author</label>
        <input type="text" name="author" required placeholder="e.g. Apostle Amos">
        <label>Content</label>
        <textarea name="content" rows="10" required></textarea>
        <button type="submit" name="add_scroll" class="btn">Publish Scroll</button>
    </form>

    <hr>
    <h2>All Scrolls</h2>
    <?php while($row = $scrolls->fetch_assoc()){ ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <small><?php echo date('d M Y', strtotime($row['created_at'])); ?></small>
            <p><?php echo nl2br(htmlspecialchars(substr($row['content'],0,150))); ?>...</p>
            <a href="admin-scroll.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this scroll?')" class="btn">Delete</a>
        </div>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>
</body>
</html>