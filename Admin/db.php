<?php
$conn = new mysqli("localhost", "root", "", "BPC");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
