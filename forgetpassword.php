<?php
include 'connection.php';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $checkRegisterSql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $checkRegisterSql);

    if (mysqli_num_rows($result) > 0) {
      $name = mysqli_fetch_assoc($result)['fullname'];
    $url = "localhost/journeymate/reset_password.php?email=" . urlencode($email); 

    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
    
   
    $mail = new PHPMailer(true);
        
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
         $mail->Subject = 'Reset Your Password - Journey Mate';
         $mail->Body = '
             <h2>Hello ' . htmlspecialchars($name) . ',</h2>
             <p>We received a request to reset your password for your Journey Mate account.</p>
             <p>Click the button below to reset your password:</p>
             <p style="margin: 20px 0;">
               <a href="' . $url . '" 
                  style="background-color: #003366; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;"
               >
                 Reset Password
               </a>
             </p>
             <p>If you didn\'t request a password reset, please ignore this email.</p>
             <br>
             <p>Regards,<br>The Journey Mate Team</p>
         ';
         
         if ($mail->send()) {
            echo "<script>alert('✅ Reset Password Link has been sent successfully! Check Your Email')</script>";
         }         
    
    
    }else{
      echo "<script>alert('❌ Email not Register')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Forgot Password</title>
</head>
<body class="bg-[#003366] flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-4 text-center text-[#003366]">Forgot Password</h2>
    <p class="text-sm text-gray-600 text-center mb-6">
      Enter your registered email to receive the password reset link.
    </p>
    
    <?php if (isset($success)): ?>
      <div class="text-green-600 mb-4 text-sm text-center"><?= $success ?></div>
    <?php elseif (isset($error)): ?>
      <div class="text-red-600 mb-4 text-sm text-center"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <input 
        type="email" 
        name="email" 
        placeholder="Enter your email" 
        required 
        class="w-full p-2 mb-4 border-2 border-gray-300 rounded"
      />
      <button 
        type="submit" 
        class="w-full p-2 bg-[#003366] text-white rounded hover:bg-[#002244]"
      >
        Send Reset Link
      </button>
    </form>

    <div class="mt-4 text-sm text-center">
      <a href="login.php" class="text-blue-600 hover:underline">Back to Sign In</a>
    </div>
  </div>
</body>
</html>
