<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scrolls | Overcomers Church Global</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="page-header">
    <h1>The Scrolls</h1>
    <p>Words of Life from the Throne - Revelation for this season</p>
</section>

<section class="container">
    <div class="scrolls-grid">
    <?php
    $result = $conn->query("SELECT * FROM scrolls ORDER BY created_at DESC");
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            echo '<div class="card">';
            echo '<h2>'.htmlspecialchars($row['title']).'</h2>';
            echo '<small>'.date('d M Y', strtotime($row['created_at'])).' | '.htmlspecialchars($row['author']).'</small>';
            echo '<p>'.nl2br(htmlspecialchars(substr($row['content'], 0, 250))).'...</p>';
            echo '<a href="scroll-view.php?id='.$row['id'].'" class="btn">Read Full Scroll</a>';
            echo '</div>';
        }
    } else {
        echo '<p>No scrolls published yet. Check back soon.</p>';
    }
    ?>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>