<?php
include("../config/db.php");

$title = $_POST['title'];
$date = $_POST['date'];
$location = $_POST['location'];
$user = 1;

$sql = "INSERT INTO events(title,event_date,location,created_by)
        VALUES (?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi",$title,$date,$location,$user);
$stmt->execute();

echo "Event created";
?>