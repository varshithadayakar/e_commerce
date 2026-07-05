<?php
include("../config/db.php");
include("../assets/components/navbar.php");

$result = $conn->query("SELECT * FROM events");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

    <h3>All Events</h3>

    <table class="table table-bordered table-striped shadow">

        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Location</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

            <tr>
                <td><?= $row['title'] ?></td>
                <td><?= $row['event_date'] ?></td>
                <td><?= $row['location'] ?></td>

                <td>
                    <a href="register_event.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
                        Register
                    </a>
                </td>
            </tr>

        <?php } ?>

    </table>

</div>