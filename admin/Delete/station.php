<?php
include '../connection.php';

if (isset($_GET['delete'])) {
    $deleteColumn = $_GET['delete'];

    $sql = "DELETE FROM station_details WHERE short_name = '$deleteColumn'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../stations.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
