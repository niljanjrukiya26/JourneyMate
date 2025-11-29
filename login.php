<?php
require 'connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
  $emailormobile = $_POST['emailormobile'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email = '$emailormobile' OR mobileno = '$emailormobile'";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
      session_start();
      if(isset($_SESSION['compartment'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['loggedIn'] = true;
        header("Location: availabletrain.php");
        exit();
      }else{
      session_unset();
      $_SESSION['username'] = $user['username'];
      $_SESSION['loggedIn'] = true;
      header("Location: index.php");
      exit();
      }
    }else{
      $passwordnotmatch = true;
    }
  }else{
    $massage = true;
  }

}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
  <body class="">
  <div
  class='sm:h-screen sm:p-16 sm:px-56 sm:m-0 sm:bg-[#003366] h-screen bg-gray-100'
>
  <div class='h-full m-0 rounded-[20px] flex sm:flex-row flex-col'>
    <div
      class='sm:w-3/5 sm:h-full sm:p-10 sm:bg-[#003366] text-white flex flex-col sm:justify-center bg-[#003366] p-6 pt-20 pb-20'
    >
      <h1 class='sm:text-4xl text-3xl font-bold'>
        <div>Welcome to</div>
        <div>JourneyMate!🚆</div>
      </h1>
      <p class='mt-4 sm:text-lg text-md text-justify'>
        Plan your perfect journey with ease! Book tickets, check schedules, and
        manage your travels all in one place.
      </p>
    </div>
    <div class='sm:w-2/5 h-full rounded-r-[20px] sm:py-8 sm:p-0 px-8 py-12'>
      <div class='bg-white sm:h-full sm:px-10 sm:py-16 px-6 py-16 rounded-xl'>
        <div class='text-xl'>Sign In</div>

        <div>
  <form action='' method='POST'>
    <div class='flex flex-col my-4'>
      <input
        type='text'
        placeholder='Email or Mobile No'
        name='emailormobile'
        class='p-1.5 rounded-[5px] border-2 border-gray-400'
      />
    </div>
    <div class='flex flex-col my-2'>
      <input
        type='password'
        placeholder='Password'
        name='password'
        class='p-1.5 rounded-[5px] border-2 border-gray-400'
      />
      <a href="./forgetpassword.php" class="text-sm text-blue-600 hover:text-blue-800 mt-1 self-end">
        Forgot Password?
      </a>
    </div>
    <?php 
    if(isset($passwordnotmatch)){
      echo "<div class='text-red-600 text-sm'>*Password not match</div>";
    }
    if(isset($massage)){
      echo "<div class='text-red-600 text-sm'>*User not found</div>";
    }
    ?>
    <div>
      <button
        type='submit'
        name='submit'
        class='p-1.5 my-3 rounded-[5px] w-full text-white bg-[#003366] '
      >
        Sign In
      </button>
    </div>
    <p class='pt-4 text-sm text-gray-600 text-center'>
      Don't have an account?
      <a href='./signup.php' class='text-blue-600 hover:text-blue-800 font-semibold'>
        Sign Up
      </a>
    </p>
  </form>
</div>

      </div>
    </div>
  </div>
</div>
  </body>
</html>
