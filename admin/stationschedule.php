<?php
include 'connection.php';
if (session_status() === PHP_SESSION_NONE) {
    // Session is not started, so start it
    session_start();
}

if (!isset($_SESSION['adminloggedIn']) || $_SESSION['adminloggedIn'] !== true) {
  header("Location: login.php");
  exit();
} // Database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen overflow-hidden">
    <div class="flex h-full">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="w-5/6 bg-gray-100 p-6  overflow-y-auto">
        <h1 class="text-3xl font-semibold text-gray-800">
                    <a href="trains.php">Trains</a> &gt;&gt; Train Schedule
                </h1>

    <!-- Table Wrapper for Horizontal Scrolling -->
    <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
    <table class="table-auto min-w-full border-collapse">
        <thead>
        <tr class="bg-gray-200">
            <th class="p-3 w-24 border border-gray-300">Station Name</th>
            <th class="p-3 w-40 border border-gray-300">Station Number</th>
            <th class="p-3 w-20 border border-gray-300">Distance</th>
            <th class="p-3 w-20 border border-gray-300">Arrival Time</th>
            <th class="p-3 w-32 border border-gray-300">Departure Time</th>
            <th class="p-3 w-32 border border-gray-300">Day Number</th>
          </tr>
        </thead>
        <tbody>
        <?php
$trainNo = $_GET['trainNo']; // ✅ Get the value correctly

$sql = "SELECT * FROM train_timing WHERE train_no = '$trainNo'  order by station_no"; 
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $stationShortName = $row['station_short_name'];

    // Get full station name
    $fetchStationNameSql = "SELECT station_name FROM station_details WHERE short_name = '$stationShortName'";
    $fetchStationNameResult = mysqli_query($conn, $fetchStationNameSql);
    $stationRow = mysqli_fetch_assoc($fetchStationNameResult);
    $stationName = $stationRow['station_name'] ?? 'N/A';

    // Display row with Tailwind styling
    echo "<tr>";
    echo "<td class='p-3 border'>" . htmlspecialchars($stationName) . "</td>";
    echo "<td class='p-3 border'>" . htmlspecialchars($row['station_no']) . "</td>";
    echo "<td class='p-3 border'>" . htmlspecialchars($row['distance']) . "</td>";
    echo "<td class='p-3 border'>" . htmlspecialchars($row['arrival_time']) . "</td>";
    echo "<td class='p-3 border'>" . htmlspecialchars($row['departure_time']) . "</td>";
    echo "<td class='p-3 border'>" . htmlspecialchars($row['day_no']) . "</td>";
    echo "</tr>";
}
?>

        </tbody>
    </table>
</div>

</div>
</body>
</html>