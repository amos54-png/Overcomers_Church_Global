<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Testimonies | Overcomers Church Global</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="page-header">
    <h1>Testimonies</h1>
    <p>Jesus is still doing wonders! Read what He has done.</p>
    <a href="testimony-share.php" class="btn">Share Your Testimony</a>
</section>

<section class="container">
    <div class="testimonies-grid">
    <?php
    $result = $conn->query("SELECT * FROM testimonies WHERE status='approved' ORDER BY created_at DESC");
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            echo '<div class="card">';
            echo '<h2>'.htmlspecialchars($row['title']).'</h2>';
            echo '<small>By '.htmlspecialchars($row['name']).' | '.date('d M Y', strtotime($row['created_at'])).'</small>';
            echo '<p>'.nl2br(htmlspecialchars($row['testimony'])).'</p>';
            echo '</div>';
        }
    } else {
        echo '<p>No testimonies yet. Be the first to testify!</p>';
        echo '<a href="testimony-share.php" class="btn">Share Your Testimony</a>';
    }
    ?>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>