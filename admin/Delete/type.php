<?php
include '../connection.php';

if (isset($_GET['delete'])) {
    $deleteColumn = $_GET['delete'];

    $sql = "DELETE FROM train_type WHERE name = '$deleteColumn'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../types.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
