<?php

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if(isset($_GET['PNR'])) {
       include 'connection.php';
        $pnr = $_GET['PNR'];
        $ticketsql = "SELECT train_no, from_s_no, to_s_no, train_depa_date, coach_type, SUM(price) AS total_price, mobileno, email from passenger where PNR = '$pnr'";
        $ticketresult = mysqli_query($conn,$ticketsql);
        $ticketdetails = mysqli_fetch_assoc($ticketresult);

        $train_no = $ticketdetails['train_no'];
        $date = $ticketdetails['train_depa_date'];
        $from_s_no = $ticketdetails['from_s_no'];
        $to_s_no = $ticketdetails['to_s_no'];
        $train_depa_date = $ticketdetails['train_depa_date'];
        $coach_type = $ticketdetails['coach_type'];
        $total_price = round($ticketdetails['total_price'],3);
        $mobile = $ticketdetails['mobileno'];
        $email = $ticketdetails['email'];

        // Get train name
        $trainnamesql = "SELECT t_name from train_details where t_no = '$train_no'";
        $trainnameresult = mysqli_query($conn,$trainnamesql);
        $trainname = mysqli_fetch_assoc($trainnameresult)['t_name'];

        // Get souce and destination short name, day number, time
        $sourcedetailssql = "SELECT * from train_timing where train_no = '$train_no' and station_no = '$from_s_no'";
        $sourcedetailsresult = mysqli_query($conn,$sourcedetailssql);
        $sourcedetails = mysqli_fetch_assoc($sourcedetailsresult);

        $destinationdetailssql = "SELECT * from train_timing where train_no = '$train_no' and station_no = '$to_s_no'";
        $destinationdetailsresult = mysqli_query($conn,$destinationdetailssql);
        $destinationdetails = mysqli_fetch_assoc($destinationdetailsresult);

        $source_short_name = $sourcedetails['station_short_name'];
        $destination_short_name = $destinationdetails['station_short_name'];
        $source_day_no = $sourcedetails['day_no'];
        $destination_day_no = $destinationdetails['day_no'];
        $source_timing = $sourcedetails['departure_time'];
        $destination_timing = $destinationdetails['arrival_time'];

        // Get source and destination date
        $source_date = date("Y-m-d", strtotime($date . " +" . ($source_day_no - 1) . " day"));
        $destination_date = date("Y-m-d", strtotime($date . " +" . ($destination_day_no - 1) . " day"));

        // Get source and destination name
        $source_name_sql = "SELECT station_name from station_details where short_name = '$source_short_name'";
        $source_name_result = mysqli_query($conn,$source_name_sql);
        $source_name = mysqli_fetch_assoc($source_name_result)['station_name'];
        $destination_name_sql = "SELECT station_name from station_details where short_name = '$destination_short_name'";
        $destination_name_result = mysqli_query($conn,$destination_name_sql);
        $destination_name = mysqli_fetch_assoc($destination_name_result)['station_name'];

        // display source and destination date and time
        $source_date_display = date("D, d M", strtotime($source_date));
        $destination_date_display = date("D, d M", strtotime($destination_date));
        $source_time_display = date("H:i", strtotime($source_timing));
        $destination_time_display = date("H:i", strtotime($destination_timing));

        //select seat no

        $seat_deatils_sql = "SELECT p_name,coach_no, seat_no, seat_type, status from passenger where PNR = '$pnr'";
        $seat_deatils_result = mysqli_query($conn,$seat_deatils_sql);

        $seat_array = [];
        while($seat_details = mysqli_fetch_assoc($seat_deatils_result)){
            array_push($seat_array, [
                'passenger_name' => $seat_details['p_name'],
                'coach_no' => $seat_details['coach_no'],
                'seat_no' => $seat_details['seat_no'],
                'seat_type' => $seat_details['seat_type'],
                'status' => $seat_details['status']
            ]);
        }



// Load PHPMailer
require './PHPMailer/Exception.php';
require './PHPMailer/PHPMailer.php';
require './PHPMailer/SMTP.php';


// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // SMTP Configuration
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                       //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'journeymate261@gmail.com';             //SMTP username
    $mail->Password   = 'urixpciosipgtiax';                     //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    $mail->SMTPDebug = 0;
    //Recipients
    $mail->setFrom('journeymate261@gmail.com', 'Journey Mate');
    $mail->addAddress("$email");

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Booking Successful - Train Ticket Details Inside';
    $mail->Body = "
    <h2>🚆 Train Ticket Booking Confirmation</h2>
    <p><strong>Train Name: </strong>".$trainname." (".$train_no.")</p>
    <p><strong>PNR Number: </strong>".$pnr."</p>
    <hr>
    <p><strong>Source: </strong>".$source_name." (".$source_short_name.")</p>
    <p><strong>Departure: </strong>".$source_date_display." - ".$source_time_display."</p>
    <p><strong>Destination: </strong>".$destination_name." (".$destination_short_name.")</p>
    <p><strong>Arrival: </strong>".$destination_date_display." - ".$destination_time_display."</p>
    <hr>
    <p><strong>Coach Type: </strong>".$coach_type."</p>
    <p><strong>Total Price: </strong>".$total_price."</p>
    <hr>
    <h3>🎟 Seat Details:</h3>
    <table border='1' cellpadding='5'>
        <tr>
            <th>Passenger Name</th>
            <th>Coach</th>
            <th>Seat No</th>
            <th>Seat Type</th>
            <th>Status</th>
        </tr>";

foreach($seat_array as $seat){
    $mail->Body .= "<tr>
                        <td>".$seat['passenger_name']."</td>
                        <td>".$seat['coach_no']."</td>
                        <td>".$seat['seat_no']."</td>
                        <td>".$seat['seat_type']."</td>
                        <td>".$seat['status']."</td>
                    </tr>";
}

$mail->Body .= "</table>
    <hr>
    <p><strong>Mobile Number: </strong>".$mobile."</p>
    <p><strong>Email: </strong>".$email."</p>
    <hr>
    <p>Please carry a valid ID proof during the journey.</p>
    <p><strong>Happy Journey! 🚆</strong></p>
    <p>— Journey Mate Team</p>";

        // Redirect to bookinghistory.php with a success flag
    if ($mail->send()) {
            if(isset($_GET['bookinghistory']) && $_GET['bookinghistory'] == true){
            header("Location: bookinghistory.php?mailstatus=success&email=" . urlencode($email));
            exit();
            }
            if(isset($_GET['insertdata']) && $_GET['insertdata'] == true){
                header("Location: confirmmassege.php");
                exit();
            }
    } else {
            echo '❌ Email could not be sent.';
    }
        

} catch (Exception $e) {
    echo "❌ Email failed: {$mail->ErrorInfo}";
}
}
?>
