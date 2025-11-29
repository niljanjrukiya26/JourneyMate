<?php
include 'connection.php'; 
if (session_status() === PHP_SESSION_NONE) {
    // Session is not started, so start it
    session_start();
}

if (!isset($_SESSION['adminloggedIn']) || $_SESSION['adminloggedIn'] !== true) {
  header("Location: login.php");
  exit();
}/// Database connection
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
    <h1 class="text-3xl font-semibold text-gray-800 mb-4">Trains</h1>
    <a href="Addform/train.php">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Add New Train</button>
    </a>

    <!-- Table Wrapper for Horizontal Scrolling -->
    <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
    <table class="table-auto min-w-full border-collapse">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-3 w-24 whitespace-nowrap border border-gray-300">Train Number</th>
                <th class="p-3 w-40 whitespace-nowrap border border-gray-300">Train Name</th>
                <th class="p-3 w-20 whitespace-nowrap border border-gray-300">Type</th>
                <th class="p-3 w-20 whitespace-nowrap border border-gray-300">Running Days</th>
                <th class="p-3 w-40 whitespace-nowrap border border-gray-300">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT *FROM train_details"; 
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr class='border-t border border-gray-300'>";
                echo "<td class='p-3  text-center whitespace-nowrap w-24 border border-gray-300'>{$row['t_no']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-40 border border-gray-300'>{$row['t_name']}</td>";
                $fetchTypeSql = "SELECT `full_name` FROM train_type WHERE type_id = '{$row['type']}'";
                $fetchTypeResult = mysqli_query($conn, $fetchTypeSql);
                $fetchType = mysqli_fetch_assoc($fetchTypeResult);
                echo "<td class='p-3 text-center whitespace-nowrap w-20 border border-gray-300'>{$fetchType['full_name']}</td>";
                echo "<td class='p-3 text-center whitespace-nowrap w-20 border border-gray-300'>";
                $fetchdaysSql = "SELECT `day` from train_days WHERE train_id = '{$row['t_no']}'";
                $fetchdaysResult = mysqli_query($conn, $fetchdaysSql);
                while ($fetchdays = mysqli_fetch_assoc($fetchdaysResult)) {
                    echo "<div>{$fetchdays['day']}</div>";
                }
                echo "</td>";
                echo "<td class='p-3 text-center w-40 whitespace-nowrap border border-gray-300'>
                <div class='flex flex-col w-full items-center gap-2'>
        
                    <!-- Show Train Schedule on top -->
                    <a href='stationschedule.php?trainNo=".$row['t_no']."'>
                        <button class='bg-blue-500 text-white px-2 py-1 rounded w-full'>Show Train Schedule</button>
                    </a>
        
                    <!-- Edit and Delete buttons below -->
                    <div class='flex gap-14'>
                        <a href='Editform/settimeschedule.php ?edit=".$row['t_no']."'>
                            <button class='bg-yellow-500 text-white px-2 py-1 rounded'>Edit</button>
                        </a>
                        <button id='" . $row['t_no'] . "' class='deleteBtn bg-red-500 text-white px-2 py-1 rounded'>Delete</button>
                    </div>
        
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
                window.location.href = 'Delete/train.php?delete=' + coachShortName;
            }
        });
    });
</script>
</body>
</html>