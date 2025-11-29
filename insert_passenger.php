<?php
session_start();
include "connection.php"; 


$query = "SELECT MAX(PNR) AS max_pnr FROM passenger";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$pnr = $row['max_pnr'] + 1;
$_SESSION['pnr'] = $pnr;

$train_no = $_SESSION['trainno'];
$from_s_no = $_SESSION['from_s_no'];
$to_s_no = $_SESSION['to_s_no'];
$train_depa_date = $_SESSION['trainarrivaldate'];
$coach_type = $_SESSION['coach_type'];
$username = $_SESSION['username']; 


$p_name = $_POST['passengerName']; 
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$coach = $_POST['coach'];
$seatNo = $_POST['seatNo'];
$seatType = $_POST['seattype'];
$price = $_POST['price'];

for ($index = 0; $index < count($seatNo); $index++) {
    $seat_no = $seatNo[$index];
    $passenger_name = $p_name[$index];  
    $coach_no = $coach[$index];         
    $seat_type = $seatType[$index];     

    $sql = "INSERT INTO passenger (PNR, p_name, train_no, from_s_no, to_s_no, train_depa_date, coach_type, coach_no, seat_no, seat_type,price,status,mobileno, email, username)
            VALUES ('$pnr', '$passenger_name', '$train_no', '$from_s_no', '$to_s_no', '$train_depa_date', '$coach_type', '$coach_no', '$seat_no', '$seat_type', '$price', 'Confirmed' ,'$mobile', '$email', '$username')";

    if (!mysqli_query($conn, $sql)) {
        echo "Error: " . mysqli_error($conn);
        exit;
    }else{
        if($index == count($seatNo)-1){
        header("Location: mail.php?PNR=" . $pnr . "&insertdata=true");
        exit();
        }
    }
}

?>
