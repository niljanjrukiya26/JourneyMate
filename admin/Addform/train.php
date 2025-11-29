<?php
include '../connection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $trainNo = $_POST['trainnumber'];
    $trainName = $_POST['trainname'];
    $type = $_POST['type'];
    $days = $_POST['days'];
    session_start();
    $_SESSION['trainNo'] = $trainNo;
    $_SESSION['trainName'] = $trainName;
    if(empty($trainNo) || empty($trainName) || $type == '' || empty($days)) {
        echo "<script>alert('Please fill in all the required fields.');</script>";
    }else{
        $sql = "INSERT INTO train_details (`t_no`,`t_name`,`type`) values ('$trainNo','$trainName','$type')";
        if(mysqli_query($conn, $sql)) {
            foreach ($days as $day) {
                $InsertDay = "INSERT INTO train_days (`train_id`,`day`) values ('$trainNo','$day')";
                mysqli_query($conn, $InsertDay);
            }
            header("Location:settimeschedule.php");
            exit();
        }else{
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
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
        <?php include '../sidebar1.php'; ?>

        <!-- Main Content -->
        <div class="w-5/6 bg-gray-100 overflow-hidden h-full p-6">
            <div>
                <h1 class="text-3xl font-semibold text-gray-800">
                    <a href="../trains.php">Trains</a> &gt;&gt; Add New Train
                </h1>

                <!-- Form Section -->
                <form id="classForm" action="" method="post" class="bg-white shadow-lg rounded-lg p-6 w-full mt-6">
                    <h2 class="text-2xl font-semibold text-gray-700 text-center mb-4">Train Details</h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-3">
                            <input type="text" name="trainnumber" placeholder="Train Number"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                            
                            <input type="text" name="trainname" placeholder="Train Name"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                            
                            <select name="type"  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none"> 
                                <option value="">Select Train Type</option>
                                <?php
                                  $fetchTypeSql = "SELECT * from train_type";
                                  $fetchTypeResult = mysqli_query($conn,$fetchTypeSql);
                                  while ($type = mysqli_fetch_assoc($fetchTypeResult)){
                                    echo "<option value='{$type['type_id']}'>{$type['full_name']}</option>";
                                  }
                                ?>
                            </select>
                        </div>

                        <div>
                          <label class="block text-lg font-semibold text-gray-700 mb-2">Select Operating Days</label>
                          <div class="flex flex-row gap-2 text-sm text-gray-800">
                            <label class="flex items-center gap-2">
                              <input type="checkbox" id="selectAll" class="accent-blue-500"> All
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Monday"> Monday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Tuesday"> Tuesday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Wednesday"> Wednesday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Thursday"> Thursday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]"  class="dayCheckbox accent-blue-500" value="Friday"> Friday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Saturday"> Saturday
                            </label>
                            <label class="flex items-center gap-2">
                              <input type="checkbox" name="days[]" class="dayCheckbox accent-blue-500" value="Sunday"> Sunday
                            </label>
                          </div>
                        </div>
                      

                    </div>

                    <div class="flex justify-between mt-6 gap-4">
                        <button type="submit" name="submit"
                            class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg font-medium transition duration-300">
                            Set Time Schedule
                        </button>
                        <a href="../trains.php" class="w-1/2 bg-gray-500 hover:bg-gray-600 text-center text-white px-4 py-3 rounded-lg font-medium transition duration-300"><button type="button" name="cancel"
                            >
                            Cancel
                        </button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
<script>
  const selectAllCheckbox = document.getElementById('selectAll');
  const dayCheckboxes = document.querySelectorAll('.dayCheckbox');

  selectAllCheckbox.addEventListener('change', () => {
    dayCheckboxes.forEach(checkbox => {
      checkbox.checked = selectAllCheckbox.checked;
    });
  });

</script>
</html>
