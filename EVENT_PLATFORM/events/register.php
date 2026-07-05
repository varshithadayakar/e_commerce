<?php
session_start();
require_once("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data safely
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $year = $_POST['year'];
    $dept = $_POST['dept'];
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'] ?? '';
    $category = $_POST['category'];
    $event_name = $_POST['event_name'];

    // If user selects "Other"
    if ($event_name === "Other" && !empty($_POST['other_event'])) {
        $event_name = trim($_POST['other_event']);
    }

    // Basic validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($gender)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: ../index.php");
        exit();
    }

    // Optional: Prevent duplicate registration for same event
    $check = $conn->prepare("SELECT id FROM event_registrations WHERE email = ? AND event_name = ?");
    $check->bind_param("ss", $email, $event_name);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['error'] = "You have already registered for this event!";
        header("Location: ../index.php");
        exit();
    }

    $check->close();

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO event_registrations 
        (full_name, email, year, dept, phone, gender, category, event_name) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssss",
        $full_name,
        $email,
        $year,
        $dept,
        $phone,
        $gender,
        $category,
        $event_name
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration Successful!";
    } else {
        $_SESSION['error'] = "Something went wrong!";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../index.php");
    exit();
}
?>