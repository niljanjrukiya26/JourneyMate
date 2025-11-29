<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = "post">
        <input type="text" name = "otp">
        <input type="submit" name= "submit">
        <input type="submit" value="Resend" name= "resend">
    </form>
</body>
</html>

<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

function sendotp(){
    
    $email = $_SESSION['email'];
    $x = rand(100000, 999999);
    $_SESSION['otp'] = $x;

    $mail = new PHPMailer(true);
    
    $mail->isSMTP();                                            
    $mail->Host       = 'smtp.gmail.com';                       
    $mail->SMTPAuth   = true;                                  
    $mail->Username   = 'journeymate261@gmail.com';            
    $mail->Password   = 'urixpciosipgtiax';                     
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;           
    $mail->Port       = 465;                                   

    
    $mail->setFrom('journeymate261@gmail.com', 'Journey Mate');
    $mail->addAddress($email, 'Nil');

    $mail->isHTML(true);
    $mail->Subject = 'Your Otp ';
    $mail->Body = 'OTP: ' . $x ;
    
    if ($mail->send()) {
        echo '✅ Email has been sent successfully!';
    } else {
        echo '❌ Email could not be sent.';
    }
}

if(isset($_POST['emailSubmit'])){
    $_SESSION['email'] = $_POST['email'];
    sendotp();
}

if(isset($_POST['resend'])){
    sendotp();
}


// if(isset($_POST['emailSubmit']) || isset($_POST['resend'])){
//     $x = rand(100000, 999999);

//     $_SESSION['otp'] = $x;

// $mail = new PHPMailer(true);
    
//     $mail->isSMTP();                                            
//     $mail->Host       = 'smtp.gmail.com';                       
//     $mail->SMTPAuth   = true;                                  
//     $mail->Username   = 'journeymate261@gmail.com';            
//     $mail->Password   = 'urixpciosipgtiax';                     
//     $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;           
//     $mail->Port       = 465;                                   

    
//     $mail->setFrom('journeymate261@gmail.com', 'Journey Mate');
//     $mail->addAddress(, 'Nil');

   
   
//     $mail->isHTML(true);
//     $mail->Subject = 'Your Otp ';
//     $mail->Body = 'OTP: ' . $x ;
    
//     if ($mail->send()) {
//         echo '✅ Email has been sent successfully!';
//     } else {
//         echo '❌ Email could not be sent.';
//     }


// }

if(isset($_POST['submit'])){
    if($_SESSION['otp'] == $_POST['otp']){
        echo "✅ Otp Matched";
        session_unset();
        session_destroy();
    }else{
        echo "❌ Otp Not Matched";
    }
}
?>
