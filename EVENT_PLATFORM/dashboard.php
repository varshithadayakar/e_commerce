<?php
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include("assets/components/navbar.php"); ?>

    <div class="container mt-4">

        <h3>Welcome
            <?= $_SESSION['name'] ?>
        </h3>

        <div class="row mt-4">

            <div class="col-md-4">
                <a href="events/list.php" class="card-box">
                    View Events
                </a>
            </div>

            <div class="col-md-4">
                <a href="events/create.php" class="card-box">
                    Create Event
                </a>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h6>Notifications</h6>
                    <div id="notify"></div>
                </div>
            </div>

        </div>
    </div>

    <script src="assets/js/notify.js"></script>

</body>

</html>