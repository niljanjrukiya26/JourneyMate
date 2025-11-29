<?php
include '../connection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $stationShortName = $_POST['stationshortname'];
    $stationName = $_POST['stationname'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    if(empty($stationShortName) || empty($stationName) || $state == '' || empty($pincode)) {
        echo "<script>alert('Please fill in all the required fields.');</script>";
    }else{
        $sql = "INSERT INTO station_details (short_name, station_name, state, pincode) 
        VALUES ('$stationShortName', '$stationName', '$state', '$pincode')";
    }

if (mysqli_query($conn, $sql)) {
    header("Location: ../stations.php");
    exit();
} else {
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
        <?php include '../sidebar1.php'; ?>

        <!-- Main Content -->
        <div class="w-5/6 bg-gray-100 overflow-hidden h-full p-6">
            <div>
                <h1 class="text-3xl font-semibold text-gray-800">
                    <a href="../stations.php">Stations</a> &gt;&gt; Edit Station
                </h1>

                <!-- Form Section -->
                <form id="classForm" action="" method="post" class="bg-white shadow-lg rounded-lg p-6 w-full mt-6">
                    <h2 class="text-2xl font-semibold text-gray-700 text-center mb-4">Station Details</h2>

                    <?php
                     if(isset($_GET['edit'])){
                        $editstationShortName = $_GET['edit'];
                        $sql = "SELECT * FROM station_details WHERE short_name = '$editstationShortName'";
                        $result = mysqli_query($conn, $sql);
                        $row  = mysqli_fetch_assoc($result);
                        
                        $editstationname = $row['station_name'];
                        $editstatename = $row['state'];
                        $editstationpincode = $row['pincode'];
                     }
                    ?>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="stationshortname" value="<?php echo $editstationShortName; ?>" placeholder="Station Short Name"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                            
                            <input type="text" name="stationname" value="<?php echo $editstationname; ?>" placeholder="Station Name"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                        <select id="locationSelect" name="state" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                              <option value="">-- Select State/UT --</option>
                        </select>


                            <input type="text" name="pincode" placeholder="Enter Pincode" value="<?php echo $editstationpincode; ?>"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                    </div>

                    <div class="flex justify-between mt-6 gap-4">
                        <button type="submit" name="submit"
                            class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg font-medium transition duration-300">
                            Submit
                        </button>
                        <a href="../stations.php" class="w-1/2 bg-gray-500 hover:bg-gray-600 text-center text-white px-4 py-3 rounded-lg font-medium transition duration-300"><button type="button" name="cancel"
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
    const statesAndUTs = [
  "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh",
  "Goa", "Gujarat", "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka",
  "Kerala", "Madhya Pradesh", "Maharashtra", "Manipur", "Meghalaya", "Mizoram",
  "Nagaland", "Odisha", "Punjab", "Rajasthan", "Sikkim", "Tamil Nadu",
  "Telangana", "Tripura", "Uttar Pradesh", "Uttarakhand", "West Bengal",
  "Andaman and Nicobar Islands", "Chandigarh", "Dadra and Nagar Haveli and Daman and Diu",
  "Delhi", "Jammu and Kashmir", "Ladakh", "Lakshadweep", "Puducherry"
];

const select = document.getElementById("locationSelect");
const selectedState = "<?php echo $editstatename; ?>"
statesAndUTs.forEach(state => {
  const option = document.createElement("option");
  option.value = state;
  option.textContent = state;
  if (state === selectedState) {
      option.selected = true;
    }
  select.appendChild(option);
});

</script>
</html>
