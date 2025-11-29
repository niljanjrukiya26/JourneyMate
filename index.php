<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['searchtrain'])) {
    $_SESSION = [];
    session_destroy();
    $_SESSION['source'] = $_POST['source'];
    $_SESSION['destination'] = $_POST['destination'];
    $_SESSION['date'] = $_POST['date'];
    $_SESSION['class'] = $_POST['class'];
    header("Location: availabletrain.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>JourneyMate - Railway Booking</title>
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navbar -->
     <?php include 'nav.php'; ?> 
    
    <!-- Main Content -->
    <div class="flex-1 flex flex-col items-center justify-center w-full bg-cover pt-16 relative"
        style="background-image: url('./img/trainBG.jpg'); background-position: center;">
        
        <!-- Blue & White Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black via-black to-black opacity-60"></div>

        <!-- Search Train Section -->
        <div class="relative z-10 bg-white p-6 rounded-lg shadow-lg max-w-3xl w-full">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Search Train</h2>
            
  <form class="grid grid-cols-1 md:grid-cols-5 gap-4" method="get" action="availabletrain.php">
    <!-- Source Dropdown -->
    <select name="source" class="p-2 border rounded outline-none" required>
        <option value="">Select Source</option>
        <?php
        $sql = "SELECT * FROM station_details";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row['short_name']) . "'>" . htmlspecialchars($row['station_name']) . "</option>";
            }
        }
        ?>
    </select>

    <!-- Destination Dropdown -->
    <select name="destination" class="p-2 border rounded outline-none" required>
        <option value="">Select Destination</option>
        <?php
        $sql = "SELECT * FROM station_details";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row['short_name']) . "'>" . htmlspecialchars($row['station_name']) . "</option>";
            }
        }
        ?>
    </select>

    <!-- Date -->
    <input type="date" name="date" id="date" class="p-2 border rounded outline-none" required />

    <!-- Class -->
    <select name="class" class="p-2 border rounded outline-none" required>
        <option value="All">All Classes</option>
        <?php
        $sql = "SELECT * FROM coaches";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row['coach_short_name']) . "'>" . htmlspecialchars($row['coach_full_name']) . "</option>";
            }
        }
        ?>
    </select>

    <!-- Search Button -->
    <button type="submit" name="searchtrain" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
        Search
    </button>
</form>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 w-full">
        <p>&copy; 2025 JourneyMate. All Rights Reserved.</p>
    </footer>
</body>
<script>
    localStorage.removeItem("selectedSeats");
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];
    // Set the min attribute to today
    document.getElementById("date").setAttribute("min", today); // Clear stored seats
</script>
</html>
