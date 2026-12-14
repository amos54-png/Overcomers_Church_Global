<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$scroll = null;

if($id > 0){
    $stmt = $conn->prepare("SELECT * FROM scrolls WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $scroll = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $scroll ? htmlspecialchars($scroll['title']) : 'Scroll Not Found'; ?> | Overcomers Church Global</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="container">
    <?php if($scroll){ ?>
        <div class="single-scroll">
            <h1><?php echo htmlspecialchars($scroll['title']); ?></h1>
            <small><?php echo date('d M Y', strtotime($scroll['created_at'])); ?> | By <?php echo htmlspecialchars($scroll['author']); ?></small>
            <hr>
            <p><?php echo nl2br(htmlspecialchars($scroll['content'])); ?></p>
            <br>
            <a href="scrolls.php" class="btn">← Back to All Scrolls</a>
        </div>
    <?php } else { ?>
        <h1>Scroll Not Found</h1>
        <p>This scroll does not exist or was removed.</p>
        <a href="scrolls.php" class="btn">Back