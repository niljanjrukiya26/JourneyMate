<?php
include 'connection.php';
session_start();
if($_SESSION['loggedIn'] == false){
    header("Location: login.php");
    exit();
}
?>
<!-- cancel_form.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cancel Ticket</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen">
<?php include 'nav.php'; ?> 
<div class='mt-10 flex items-center justify-center h-screen bg-gray-100'>
  <form action="cancel_ticket_mailer.php" method="POST" class="bg-white p-8 rounded shadow-md w-96">
    <h2 class="text-2xl font-bold mb-4">Cancel Your Ticket</h2>
    <input type="text" name="pnr" placeholder="Enter PNR" required class="w-full mb-4 p-2 border rounded" />
    <input type="email" name="email" placeholder="Enter Email" required class="w-full mb-4 p-2 border rounded" />
    <button type="submit" name="cancel" class="bg-blue-500 text-white px-4 py-2 rounded">Send OTP</button>
  </form>
</div>
</body>
</html>
