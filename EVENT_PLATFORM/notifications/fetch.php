<?php
include("../config/db.php");

$user_id = 1;

$result = $conn->query("SELECT * FROM notifications 
                        WHERE user_id=$user_id AND is_read=0");

while ($row = $result->fetch_assoc()) {
    echo "<p>" . $row['message'] . "</p>";
}
?>