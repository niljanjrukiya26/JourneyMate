<?php
include '../connection.php';

if (isset($_GET['delete'])) {
    $deleteColumn = $_GET['delete'];

    $sql = "DELETE FROM train_details WHERE t_no = '$deleteColumn'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../trains.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
