<?php
include 'connection.php';
if (session_status() === PHP_SESSION_NONE) {
    // Session is not started, so start it
    session_start();
}

if (!isset($_SESSION['adminloggedIn']) || $_SESSION['adminloggedIn'] !== true) {
  header("Location: login.php");
  exit();
}// Database connection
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
    <h1 class="text-3xl font-semibold text-gray-800 mb-4">Classes</h1>
    <a href="Addform/class.php">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Add New Class</button>
    </a>

    <!-- Table Wrapper for Horizontal Scrolling -->
    <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
    <table class="table-auto min-w-full border-collapse">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-3 w-24 whitespace-nowrap border border-gray-300">Class Short Name</th>
                <th class="p-3 w-40 whitespace-nowrap border border-gray-300">Class Name</th>
                <th class="p-3 w-20 whitespace-nowrap border border-gray-300">Class Sign</th>
                <th class="p-3 w-20 whitespace-nowrap border border-gray-300">Price</th>
                <th class="p-3 w-32 whitespace-nowrap border border-gray-300">No of Compartment</th>
                <th class="p-3 w-32 whitespace-nowrap border border-gray-300">LeftSide Seats</th>
                <th class="p-3 w-32 whitespace-nowrap border border-gray-300">RightSide Seats</th>
                <th class="p-3 w-32 whitespace-nowrap border border-gray-300">Class Type</th>
                <th class="p-3 w-40 whitespace-nowrap border border-gray-300">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM coaches"; 
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr class='border-t border border-gray-300'>";
                echo "<td class='p-3  text-center whitespace-nowrap w-24 border border-gray-300'>{$row['coach_short_name']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-40 border border-gray-300'>{$row['coach_full_name']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-20 border border-gray-300'>{$row['coach_sign']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-20 border border-gray-300'>{$row['price']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-32 border border-gray-300'>{$row['compartment']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-32 border border-gray-300'>{$row['leftside']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-32 border border-gray-300'>{$row['rightside']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-32  border border-gray-300'>{$row['coach_type']}</td>";
                echo "<td class='p-3 text-center w-40 whitespace-nowrap border border-gray-300'>
                      <div class='flex gap-2 justify-center'>
                    <a href='Editform/class.php?edit=".$row['coach_short_name']."'>
                        <button class='bg-yellow-500 text-white px-2 py-1 rounded'>Edit</button>
                    </a>
                    <button id='" . $row['coach_short_name'] ."' class='deleteBtn bg-red-500 text-white px-2 py-1  rounded'>Delete</button>
                </div>
              </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</div>
<script>
    const deleteButtons = document.querySelectorAll('.deleteBtn');

    deleteButtons.forEach(button => {
        button.addEventListener('click', () => {
            const coachShortName = button.id;
            const confirmation = confirm('Are you sure you want to delete ' + coachShortName + '?');

            if (confirmation) {
                window.location.href = 'Delete/class.php?delete=' + coachShortName;
            }
        });
    });
</script>
</body>
</html>