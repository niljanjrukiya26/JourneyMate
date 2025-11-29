<?php
include 'connection.php';
session_start();
if (isset($_POST['submit'])) {
    $isOtp = $_POST['otp'];
    if ($isOtp == $_SESSION['otp']) {
        $sql = "UPDATE passenger SET status='cancelled' WHERE PNR ='" . $_SESSION['cancel_pnr'] . "'";
        if (mysqli_query($conn, $sql)) {
            $username = $_SESSION['username'];
            $loggedIn = $_SESSION['loggedIn'];
            session_unset();
            $_SESSION['username'] = $username;
            $_SESSION['loggedIn'] = $loggedIn;
            echo "<script>alert('✅ Ticket Cancelled Successfully');window.location.href='cancel_ticket_form.php';</script>";
        }
    }else{
        echo "<script>alert('❌ Otp Not Matched');</script>";
    }
}
?>

<!-- enter_otp.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enter OTP to Cancel Ticket</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

  <form action="" method="POST" class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">OTP Verification</h2>

    <label class="block mb-2 text-sm text-gray-700">Enter the OTP sent to your email</label>
    <input
      type="text"
      name="otp"
      placeholder="6-digit OTP"
      required
      class="w-full px-4 py-2 border rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400"
    />

    <button
      type="submit"
      name="submit"
      class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition"
    >
      Verify & Cancel Ticket
    </button>

    <div class="mt-4 text-center text-sm">
      Didn’t receive OTP? <a href="cancel_ticket_mailer.php?resend=1" class="text-blue-600 hover:underline">Resend</a>
    </div>
  </form>

</body>
</html>
