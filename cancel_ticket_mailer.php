<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';


session_start();
include 'connection.php'; // Make sure it connects to your bookings DB
if(isset($_POST['cancel'])){
    $_SESSION['cancel_pnr'] = $_POST['pnr'];
    $_SESSION['cancel_email'] = $_POST['email'];
}
// Step 1: Send OTP
if (!isset($_POST['submit']) || isset($_POST['resend']) || isset($_POST['cancel'])) {
    $pnr = $_SESSION['cancel_pnr'];
    $email = $_SESSION['cancel_email'];

    // Validate PNR and email
    $query = "SELECT * FROM passenger WHERE PNR ='$pnr' AND email='$email' AND status != 'cancelled'";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    $name = $row['name'];
    $depature_date = date('Y-m-d', strtotime($row['train_depa_date']));
    $depature_date_formatted = date('Y-m-d ', strtotime($depature_date));
    
    if($depature_date_formatted <= date('Y-m-d')) {
     }else{
    if (mysqli_num_rows ($res) > 0) {
        $x = rand(100000, 999999);
        $_SESSION['otp'] = $x;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();                                            
            $mail->Host       = 'smtp.gmail.com';                      
            $mail->SMTPAuth   = true;                                  
            $mail->Username   = 'journeymate261@gmail.com';            
            $mail->Password   = 'urixpciosipgtiax';                    
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;           
            $mail->Port       = 465;

            $mail->setFrom('journeymate261@gmail.com', 'Journey Mate');
            $mail->addAddress($email,$name);

            $mail->isHTML(true);
            $mail->Subject = 'Cancel Ticket Verification - Your OTP';
            $mail->Body = "
                <h2>Journey Mate</h2>
                <p>You requested to cancel your ticket with PNR: <strong>$pnr</strong></p>
                <p>Please use the following One Time Password (OTP) to confirm cancellation:</p>
                <h3 style='color: #2d89ef;'>$x</h3>
                <p>Don't share this OTP with anyone.</p>
                <br>
                <p>Regards,<br>Journey Mate Team</p>
            ";

            if ($mail->send()) {
                echo "<script>alert('✅ OTP sent successfully!');</script>";
                header("Location: cancel_ticket_verify_otp.php");
                exit();
            } else {
                echo '❌ Email could not be sent.';
            }
        } catch (Exception $e) {
            echo "Email error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('❌ Invalid PNR or Email');window.location.href='cancel_ticket_form.php';</script>";
    }
}}
?>
