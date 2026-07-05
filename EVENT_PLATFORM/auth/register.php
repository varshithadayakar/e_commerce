<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $year = $_POST['year'];
    $dept = $_POST['dept'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $category = $_POST['category'];
    $event_name = $_POST['event_name'];
    $other_event = $_POST['other_event'] ?? '';

    if ($event_name == "Other") {
        $event_name = $other_event;
    }

    $sql = "INSERT INTO registrations 
    (full_name,email,year,dept,phone,gender,category,event_name,other_event) 
    VALUES 
    ('$full_name','$email','$year','$dept','$phone','$gender','$category','$event_name','$other_event')";

    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "error";
    }

    $conn->close();
}
?>