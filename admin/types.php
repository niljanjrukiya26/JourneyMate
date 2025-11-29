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
    <h1 class="text-3xl font-semibold text-gray-800 mb-4">Types</h1>
    <a href="Addform/type.php">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Add New Type</button>
    </a>

    <!-- Table Wrapper for Horizontal Scrolling -->
    <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
    <table class="table-auto min-w-full border-collapse">
    <thead class="border border-gray-300">
    <tr class="bg-gray-200 border border-gray-300">
        <th rowspan="2" class="p-3 w-24 whitespace-nowrap border border-gray-300">Short Name</th>
        <th rowspan="2" class="p-3 w-40 whitespace-nowrap border border-gray-300">Full Name</th>
        <?php
            include 'connection.php';
            $countCoachesSql = "SELECT COUNT(*) AS total_coaches FROM coaches";
            $countCoachesResult = mysqli_query($conn, $countCoachesSql);
            $countCoachesRow = mysqli_fetch_assoc($countCoachesResult);
            $totalCoaches = $countCoachesRow['total_coaches'];
            echo "<th colspan='" . $totalCoaches . "' class='p-3 w-40 whitespace-nowrap text-center border border-gray-300'>No Of Coaches</th>";
        ?>
<th rowspan="2" class="p-3 w-12 whitespace-nowrap border border-gray-300">Actions</th>

    </tr>

    <tr class="bg-gray-200 border border-gray-300">
        <?php
            $fetchCoachesSql = "SELECT * FROM coaches";
            $fetchCoachesResult = mysqli_query($conn, $fetchCoachesSql);
            while ($fetchCoaches = mysqli_fetch_assoc($fetchCoachesResult)) {
                echo "<th class='p-3 w-10 whitespace-nowrap text-center border border-gray-300'>{$fetchCoaches['coach_short_name']}</th>";
            }
        ?>
    </tr>
</thead>

        <tbody>
        <?php
$fetchTypeSql = "SELECT * FROM train_type";
$fetchTypeResult = mysqli_query($conn, $fetchTypeSql);

while ($fetchTypeRow = mysqli_fetch_assoc($fetchTypeResult)) {
    echo "<tr class='border-t border border-gray-300'>";
    echo "<td class='p-3 text-center whitespace-nowrap w-24 border border-gray-300'>{$fetchTypeRow['name']}</td>";
    echo "<td class='p-3 text-center whitespace-nowrap w-24 border border-gray-300'>{$fetchTypeRow['full_name']}</td>";

    $fetchCoacheDataSql = "SELECT * FROM coaches"; 
    $fetchCoacheDataResult = mysqli_query($conn, $fetchCoacheDataSql);

    while ($fetchCoacheData = mysqli_fetch_assoc($fetchCoacheDataResult)) {
        $noOfCoachesSql = "SELECT `{$fetchCoacheData['coach_short_name']}` FROM train_type WHERE name = '{$fetchTypeRow['name']}'";
        $noOfCoachesResult = mysqli_query($conn, $noOfCoachesSql);

        if ($noOfCoachesResult) {
            $noOfCoaches = mysqli_fetch_assoc($noOfCoachesResult);
            echo "<td class='p-3 text-center whitespace-nowrap w-10 border border-gray-300'>{$noOfCoaches[$fetchCoacheData['coach_short_name']]}</td>";
        } else {
            echo "<td class='p-3 text-center whitespace-nowrap w-10 border border-gray-300'>-</td>"; 
        }
    }
    echo "<td class='p-3 text-center w-12 whitespace-nowrap border border-gray-300'>
    <div class='flex gap-2 justify-center'>
        <a href='Editform/type.php?edit=".$fetchTypeRow['name']."'>
            <button class='bg-yellow-500 text-white px-4 py-1 rounded'>Edit</button>
        </a>
        <button id='{$fetchTypeRow['name']}'  class='deleteBtn bg-red-500 text-white px-4 py-1 rounded'>Delete</button>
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
            const typeShortName = button.id;
            const confirmation = confirm('Are you sure you want to delete ' + typeShortName + '?');

            if (confirmation) {
                window.location.href = 'Delete/type.php?delete=' + typeShortName;
            }
        });
    });
</script>
</body>
</html>