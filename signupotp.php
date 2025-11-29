<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journey Mate | OTP Verification</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 sm:bg-[#003366] min-h-screen flex flex-col items-center justify-center p-4">

    <!-- Website Name -->
    <h1 class="text-4xl font-bold text-white mb-6">Journey Mate</h1>

    <!-- OTP Form -->
    <form action="" method="post" class="bg-white p-6 rounded-lg shadow-md w-full max-w-sm">
        <h2 class="text-2xl font-semibold mb-4 text-center text-gray-800">Enter OTP</h2>

        <input 
            type="text" 
            name="otp" 
            placeholder="Enter OTP"
            class="w-full px-4 py-2 border border-gray-300 rounded-md mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <div class="flex justify-between">
            <input 
                type="submit" 
                name="submit" 
                value="Verify" 
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 cursor-pointer"
            >
            <input 
                type="submit" 
                value="Resend" 
                name="resend" 
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 cursor-pointer"
            >
        </div>
    </form>

</body>
</html>


<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

session_start();
if(!isset($_POST['submit']) || isset($_POST['resend'])){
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
    $mail->addAddress($_SESSION['email'], $_SESSION['name']);

   
   
    $mail->isHTML(true);
    $mail->Subject = 'Account Verification - Your One Time Password (OTP)';
    $mail->Body = '
        <h2>Welcome to Journey Mate</h2>
        <p>Thank you for signing up! To complete your registration, please use the following One Time Password (OTP):</p>
        <h3 style="color: #2d89ef;">' . $x . '</h3>
        <p>Please do not share it with anyone.</p>
        <br>
        <p>Regards,<br>The Journey Mate Team</p>
    ';
    
    
    if ($mail->send()) {
        echo "<script>alert('✅ Otp has been sent successfully! Check Your Email')</script>";
    } else {
        echo '❌ Email could not be sent.';
    }


}



if(isset($_POST['submit'])){
    if($_SESSION['otp'] == $_POST['otp']){
        $username = $_SESSION['username'];
        $email = $_SESSION['email'] ;
        $mobileno =  $_SESSION['mobileno'] ;
        $name = $_SESSION['name'] ;
        $password = password_hash($_SESSION['password'], PASSWORD_DEFAULT);
        include 'connection.php';
        $sql = "INSERT INTO users (username,fullname ,email, mobileno, password) VALUES ('$username', '$name','$email', '$mobileno', '$password')";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            session_unset();
            session_destroy();
            header("Location:login.php");
            exit();
        }
    }else{
        echo "❌ Otp Not Matched";
    }
}
?>