<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['login']) && $_SERVER['REQUEST_METHOD'] == 'POST')
{
    header("Location: login.php");
    exit();
}

if (isset($_POST['logout']) && $_SERVER['REQUEST_METHOD'] == 'POST'){
  session_destroy();
  $_SESSION['loggedIn'] = false;
  header("Location: index.php");
  exit();
}

if(!isset($_SESSION['loggedIn'])){
  $_SESSION['loggedIn'] = false;
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Document</title>
</head>
<body>
<div
      class='w-full h-16  bg-[#003366] fixed top-0 left-0 flex justify-between items-center px-6 shadow-lg z-50'
    >
      <!-- Website Name -->
      <h1 class='text-white text-2xl font-bold'>JourneyMate</h1>

      <!-- Navigation Links -->
      <div class='hidden md:flex space-x-6'>
        <a href='./index.php' class='text-white hover:underline'>Home</a>
        <!-- <a href='#' class='text-white hover:underline'>Booking</a> -->
        <a href='./bookinghistory.php' class='text-white hover:underline'>Booking History</a>
        <a href='./cancel_ticket_form.php' class='text-white hover:underline'>Cancel Ticket</a>
        <a href='./aboutus.php' class='text-white hover:underline'>About Us</a>
      </div>

      <!-- Sign In & Sign Up -->
       <form action ='' method='POST'>
      <div class='space-x-4'>
      <?php
      if(isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] == true){
        echo "<span class='text-white font-semibold'>" . $_SESSION['username'] . "</span>";
        echo "<button type='submit' name='logout'
        class='bg-white text-blue-500 px-4 py-1 rounded hover:bg-gray-200 transition'
      >
        Sign Out
      </button> ";
    }else{
       echo " <button type='submit' name='login'
          class='text-white border border-white px-4 py-1 rounded hover:bg-white hover:text-blue-500 transition'
        >
          Sign In
        </button>";
    }
      ?>
      </div>
</form>
    </div>
</body>
</html>