<?php
include 'db.php';
$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $request = $conn->real_escape_string($_POST['request']);

    $sql = "INSERT INTO prayer_requests (name, phone, request, status) VALUES ('$name', '$phone', '$request', 'new')";
    if($conn->query($sql)){
        $message = "Your prayer request has been received. We are praying with you. God will answer!";
    } else {
        $message = "Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prayer Request | Overcomers Church Global</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="page-header">
    <h1>Prayer Request</h1>
    <p>You are not alone. Tell us, let us stand with you in prayer.</p>
</section>

<section class="container">
    <?php if($message != ""){ echo '<p class="success">'.$message.'</p>'; } ?>

    <form method="POST" class="form-box">
        <label>Your Name</label>
        <input type="text" name="name" required placeholder="Your full name">

        <label>Phone / WhatsApp (Private)</label>
        <input type="text" name="phone" placeholder="e.g. +260 ...">

        <label>Your Prayer Request</label>
        <textarea name="request" rows="8" required placeholder="Write your prayer request here... It is kept private."></textarea>

        <button type="submit" class="btn">Send Prayer Request</button>
    </form>
</section>

<?php include 'footer.php'; ?>
</body>
</html>