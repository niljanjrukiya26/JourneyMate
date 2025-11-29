<?php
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
  <title>Admin Sidebar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="w-1/6 bg-gray-800 h-screen text-white">
    <div class="p-6 flex flex-col h-full justify-between">
      <!-- Header -->
      <div>
        <h2 class="text-2xl font-bold text-center text-blue-400">
          Journey Mate
          <div class="text-sm text-white">Admin Site</div>
        </h2>

        <!-- Navigation -->
        <div class="flex flex-col gap-3 mt-10">
          <a href="../home.php" class="px-4 py-2 rounded-md hover:bg-gray-700 block">Home</a>
          <a href="../classes.php" class="px-4 py-2 rounded-md hover:bg-gray-700 block">Classes</a>
          <a href="../types.php" class="px-4 py-2 rounded-md hover:bg-gray-700 block">Types</a>
          <a href="../trains.php" class="px-4 py-2 rounded-md hover:bg-gray-700 block">Trains</a>
          <a href="../stations.php" class="px-4 py-2 rounded-md hover:bg-gray-700 block">Stations</a>

          <!-- Add Admin (Only for SUPER ADMIN) -->
          <a
            href="addadmin.php"
            class="px-4 py-2 rounded-md hover:bg-red-600 <?php  echo (isset($_SESSION['adminrole']) && $_SESSION['adminrole'] == 'SUPER ADMIN') ? 'block' : 'hidden'; ?>"
          >
            Add Admin
          </a>
        </div>
      </div>

      <!-- Footer: Username & Logout -->
      <div class="mt-10">
        <div class="px-4 pt-2 text-green-500 font-semibold rounded-md block">
          <?php echo $_SESSION["adminusername"]; ?>
        </div>
        <a
          href="logout.php"
          class="mt-2 px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 block transition duration-300"
        >
          Log Out
        </a>
      </div>
    </div>
  </div>
</body>
</html>
