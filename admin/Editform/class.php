<?php
include '../connection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $price = $_POST['price'];
    $noOfCompartments = $_POST['compartments'];
    $leftside = $_POST['leftside'];
    $rightside = $_POST['rightside'];

    if(empty($price) ||  empty($noOfCompartments) || $leftside == '' ||  $rightside == '') {
        echo "<script>alert('Please fill in all the required fields.');</script>";
    }else{
        $sql = "UPDATE coaches SET price = '$price', compartment = '$noOfCompartments', rightside = '$rightside', leftside = '$leftside' WHERE coach_short_name = '$_GET[edit]'";
    }


if (mysqli_query($conn, $sql)) {
    header("Location: ../classes.php");
    exit();
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
} 
}
?>

<?php
if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['edit'])) {
    $editclassShortName = $_GET['edit'];
    $sql = "SELECT * FROM coaches WHERE coach_short_name = '$editclassShortName'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $editclassName = $row['coach_full_name'];
    $editclassSign = $row['coach_sign'];
    $editprice = $row['price'];
    $editclasstype = $row['coach_type'];
    $editnoOfCompartments = $row['compartment'];
    $editleftside = $row['leftside'];
    $editrightside = $row['rightside'];
    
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
                    <a href="../classes.php">Classes</a> &gt;&gt; Edit Class
                </h1>

                <!-- Form Section -->
                <form id="classForm" action="class.php?edit=<?php echo $editclassShortName; ?>" method="post" class="bg-white shadow-lg rounded-lg p-6 w-full mt-6">
                    <h2 class="text-2xl font-semibold text-gray-700 text-center mb-4">Class Details</h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" value="<?php echo $editclassShortName; ?>" name="classShortName" placeholder="Class Short Name"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" disabled>
                            
                            <input type="text" value="<?php echo $editclassName; ?>" name="className" placeholder="Class Name"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" disabled>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <input type="text" value="<?php echo $editclassSign; ?>" name="classSign" placeholder="Class Sign"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" disabled>

                            <input type="text" value="<?php echo $editprice; ?>" name="price" placeholder="Price"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

                            <select name="classtype" id="classtype"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                                <option value="">Select Class Type</option>
                                <option <?php if ($editclasstype === 'Sleeper') echo 'selected'; ?> value="Sleeper">Sleeper</option>
                                <option <?php if ($editclasstype === 'Seating') echo 'selected'; ?> value="Seating">Seating</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <input type="number" value="<?php echo $editnoOfCompartments; ?>" name="compartments" placeholder="No of Compartments"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

                            <select name="leftside" id="leftside"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                                <option value="">Select Left Side Seats</option>
                                <option value="">Pleace Select Class Type</option>
                            </select>

                            <select name="rightside" id="rightside"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
                                <option value="">Select Right Side Seats</option>
                                <option value="">Pleace Select Class Type</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-between mt-6 gap-4">
                        <button type="submit" name="submit"
                            class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg font-medium transition duration-300">
                            Submit
                        </button>
                        <a href="../classes.php" class="w-1/2 bg-gray-500 hover:bg-gray-600 text-center text-white px-4 py-3 rounded-lg font-medium transition duration-300"><button type="button" name="cancel"
                            >
                            Cancel
                        </button></a>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let classtype = document.getElementById('classtype');
        let leftside = document.getElementById('leftside');
        let rightside = document.getElementById('rightside');
            if (classtype.value === 'Sleeper') {
                leftside.innerHTML = `<option value=''>Select Left Side Seats</option><option <?php if ($editleftside == '0') echo 'selected'; ?> value='0'>0</option><option <?php if ($editleftside === '2') echo 'selected'; ?>   value='2'>2</option><option <?php if ($editleftside === '4') echo 'selected'; ?> value='4'>4</option><option <?php if ($editleftside === '6') echo 'selected'; ?> value='6'>6</option>`;
                rightside.innerHTML = `<option value=''>Select Right Side Seats</option><option <?php if ($editrightside == '0') echo 'selected'; ?> value='0'>0</option><option <?php if ($editrightside === '2') echo 'selected'; ?> value='2'>2</option>`;
            }

            if (classtype.value === 'Seating') {
                leftside.innerHTML = `<option value=''>Select Left Side Seats</option><option <?php if ($editleftside == '0') echo 'selected'; ?> value='0'>0</option><option <?php if ($editleftside === '2') echo 'selected'; ?> value='2'>2</option><option <?php if ($editleftside === '4') echo 'selected'; ?> value='4'>4</option><option <?php if ($editleftside === '6') echo 'selected'; ?> value='6'>6</option>`;
                rightside.innerHTML = `<option value=''>Select Right Side Seats</option><option <?php if ($editrightside     == '0') echo 'selected'; ?> value='0'>0</option><option <?php if ($editrightside === '2') echo 'selected'; ?> value='2'>2</option><option <?php if ($editrightside === '4') echo 'selected'; ?> value='4'>4</option><option <?php if ($editrightside === '6') echo 'selected'; ?> value='6'>6</option>`;
            }
    </script>

</body>
</html>
