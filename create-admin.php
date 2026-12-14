<?php
include 'db.php';

// Change these 2 lines to what YOU want
$username = 'pastor';
$password = '1234';

$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed')";
if($conn->query($sql)){
    echo "Admin created! Username: pastor, Password: 1234. DELETE this file now!";
} else {
    echo "Error: " . $conn->error;
}
?>