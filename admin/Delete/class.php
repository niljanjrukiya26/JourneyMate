<?php
include '../connection.php';

if (isset($_GET['delete'])) {
    $deleteColumn = $_GET['delete'];

    $sql = "DELETE FROM coaches WHERE coach_short_name = '$deleteColumn'";
    $deletesql = "ALTER TABLE train_type DROP COLUMN $deleteColumn";

    if (mysqli_query($conn, $sql) && mysqli_query($conn, $deletesql)) {
        header("Location: ../classes.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
