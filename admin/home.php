<?php
include 'connection.php';
if (session_status() === PHP_SESSION_NONE) {
  // Session is not started, so start it
  session_start();
}

if (!isset($_SESSION['adminloggedIn']) || $_SESSION['adminloggedIn'] !== true) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-100 h-screen overflow-hidden">
    <div class="flex h-full">
      <!-- Sidebar -->
       <?php include 'sidebar.php'; ?>
      <!-- Main Content -->
      <div class="w-5/6 bg-gray-100 overflow-hidden h-full p-6">
        <h1 class="text-3xl font-semibold text-gray-800">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome to the admin dashboard.</p>
        <?php
         $noofBookingSql = "SELECT count(distinct PNR) as total_bookings FROM passenger";
         $noofBookingResult = mysqli_query($conn, $noofBookingSql);
         $noofBooking = mysqli_fetch_assoc($noofBookingResult)['total_bookings'];

         $noofTrainSql = "SELECT count(distinct t_no) as total_trains FROM train_details";
         $noofTrainResult = mysqli_query($conn, $noofTrainSql);
         $noofTrain = mysqli_fetch_assoc($noofTrainResult)['total_trains'];

         $noofStationSql = "SELECT count(distinct short_name) as total_stations FROM station_details";
         $noofStationResult = mysqli_query($conn, $noofStationSql);
         $noofStation = mysqli_fetch_assoc($noofStationResult)['total_stations'];
        ?>

        <!-- Stats Cards (Column Layout) -->
        <div class="flex flex-col gap-6 mt-6 w-full">
  <div class="bg-white rounded-2xl shadow-md p-6 w-full">
    <h2 class="text-xl font-semibold text-gray-700">Total Bookings</h2>
    <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $noofBooking; ?></p>
  </div>
  <div class="bg-white rounded-2xl shadow-md p-6 w-full">
    <h2 class="text-xl font-semibold text-gray-700">Total Trains</h2>
    <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $noofTrain; ?></p>
  </div>
  <div class="bg-white rounded-2xl shadow-md p-6 w-full">
    <h2 class="text-xl font-semibold text-gray-700">Total Stations</h2>
    <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo $noofStation; ?></p>
  </div>
</div>

      </div>
    </div>
  </body>
</html>
