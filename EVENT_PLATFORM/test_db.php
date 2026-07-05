<?php
$conn = new mysqli("localhost", "root", "", "event_platform");

if ($conn->connect_error) {
    die("Database NOT found ❌");
}

echo "Database connected successfully ✅";
?>