<?php
include 'connection.php'; // Database connection
if (session_status() === PHP_SESSION_NONE) {
    // Session is not started, so start it
    session_start();
}
if (!isset($_SESSION['adminloggedIn']) || $_SESSION['adminloggedIn'] !== true) {
    header("Location: login.php");
    exit();
  }

if(isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $mobileno = $_POST['mobile'];
    $password = password_hash($mobileno, PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO admin (username, email, mobileno, password, role) VALUES ('$username', '$email', '$mobileno', '$password', '$role')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Admin added successfully!');</script>";
        header("Location: home.php");
        exit();
    }else{
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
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
<div class="w-5/6 bg-gray-100 p-6 overflow-y-auto">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Add New Admin</h2>
        <form action="" method="POST" class="space-y-4">
            <!-- Username -->
            <div>
                <label for="username" class="block text-gray-700 font-medium mb-1">Username:</label>
                <input type="text" id="username" name="username" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">Email:</label>
                <input type="text" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Mobile No -->
            <div>
                <label for="mobile" class="block text-gray-700 font-medium mb-1">Mobile No:</label>
                <input type="text" id="mobile" name="mobile" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Role -->
            <div>
                <span class="block text-gray-700 font-medium mb-1">Role:</span>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="role" value="ADMIN" class="mr-2" required>
                        <span>ADMIN</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="role" value="SUPER ADMIN" class="mr-2" required>
                        <span>SUPER ADMIN</span>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" name="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>

</div>

</body>
</html>