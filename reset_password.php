<?php
include 'connection.php';
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_GET["email"]; // In real app, use token
    $password = $_POST["password"];
    $confirmpassword = $_POST["confirm_password"];

    $emptypassword=$passlowercaseerror=$passdigiterror=$passlengtherror=$passspecialerror=$passuppercaseerror=$confirmpassworderror= false;
    $insertdata = true;
    // password check
    if(empty($password)){
        $emptypassword = true;
        $insertdata = false;
      }else{
        if(strlen($password) < 8 || strlen($password) > 15){
          $passlengtherror = true;
          $insertdata = false;
        }
        if(!preg_match('/[A-Z]/', $password)){
          $passuppercaseerror = true;
          $insertdata = false;
        }
        if(!preg_match('/[a-z]/', $password)){
          $passlowercaseerror = true;
          $insertdata = false;
        }
        if(!preg_match('/[0-9]/', $password)){
          $passdigiterror = true;
          $insertdata = false;
        }
        if(!preg_match('/[^A-Za-z0-9]/', $password)){
          $passspecialerror = true;
          $insertdata = false;
        }
      }

      if($password != $confirmpassword){
        $confirmpassworderror = true;
        $insertdata = false;
      }

      if($insertdata){
        $password1 = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = '$password1' WHERE email = '$email'";
        if(mysqli_query($conn, $sql)){
            header("Location: login.php");
            exit;
        }
      }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Reset Password</title>
</head>
<body class="bg-[#003366] flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-4 text-center text-[#003366]">Reset Password</h2>
    
    <?php if (isset($success)): ?>
      <div class="text-green-600 mb-4 text-sm text-center"><?= $success ?></div>
    <?php elseif (isset($error)): ?>
      <div class="text-red-600 mb-4 text-sm text-center"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
    <div class='p-1'>
      <input 
        type="password" 
        name="password" 
        placeholder="New Password" 
     class="w-full p-2 mb-4 border-2 border-gray-300 rounded"
      />
      <?php
                if(isset($_POST['submit'])){
                    if($emptypassword){
                        echo "<div class='text-red-700 text-sm'>*Please Enter Your Password</div>";
                    }
                        if($passlengtherror){
                            echo "<div class='text-red-700 text-sm'>*Password must be between 8 to 15 characters</div>";
                        }
                        if($passuppercaseerror){
                            echo "<div class='text-red-700 text-sm'>* At least one uppercase letter</div>";
                        }
                        if($passlowercaseerror){
                            echo "<div class='text-red-700 text-sm'>* At least one lowercase letter</div>";
                        }
                        if($passdigiterror){
                            echo "<div class='text-red-700 text-sm'>* At least one digit</div>";
                        }
                        if($passspecialerror){
                            echo "<div class='text-red-700 text-sm'>* At least one special character</div>";
                        }
                    }
                  
                
                ?>
      </div>
      <div class='p-1'>
      <input 
        type="password" 
        name="confirm_password" 
        placeholder="Confirm Password"  
        class="w-full p-2 mb-4 border-2 border-gray-300 rounded"
      />
             <?php
                if(isset($_POST['submit'])){
                    if($confirmpassworderror){
                        echo "<div class='text-red-700 text-sm'>*Password not match</div>";
                    }
                }
                ?>
        </div>
      <button 
        type="submit" 
        name="submit"
        class="w-full p-2 bg-[#003366] text-white rounded hover:bg-[#002244]"
      >
        Reset Password
      </button>
    </form>
  </div>
</body>
</html>
