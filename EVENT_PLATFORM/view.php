<?php
include("config/db.php");
$result = $conn->query("SELECT * FROM registrations ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registered Students</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #1d2671;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .back-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background: #1d2671;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <h2>Registered Students</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Year</th>
            <th>Dept</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Category</th>
            <th>Event</th>
            <th>Date</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['full_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['year'] ?></td>
                <td><?= $row['dept'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['category'] ?></td>
                <td><?= $row['event_name'] ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
        <?php } ?>

    </table>

    <a href="index.php" class="back-btn">Back to Registration</a>

</body>

</html>