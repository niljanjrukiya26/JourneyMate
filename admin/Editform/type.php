<?php
include '../connection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $Coaches = $_POST['Coach'];
    $noOfCoach = array();
    foreach($Coaches as $coach){
        $noOfCoach[] = $coach;
    }
    $sizeOfarray = sizeof($noOfCoach);
    $i=0;
    $coacheSql1 = "SELECT * from coaches";
    $coachResult1 = mysqli_query($conn,$coacheSql1);
    while ($coach1 = mysqli_fetch_assoc($coachResult1)){
        $insertValueCoachSql = "UPDATE train_type SET `{$coach1['coach_short_name']}` = '{$noOfCoach[$i]}' WHERE name = '$_GET[edit]'";
        $insertValueCoachResult = mysqli_query($conn,$insertValueCoachSql);
        $i++;
        if($sizeOfarray == $i){
            header("Location: ../types.php");
            exit();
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
                    <a href="../types.php">Types</a> &gt;&gt; Edit Type
                </h1>
                <?php 
                if(isset($_GET['edit'])){
                    $name = $_GET['edit'];
                    $fetchTypeDetailsSql = "SELECT * FROM train_type WHERE name = '$name'";
                    $fetchTypeResult = mysqli_query($conn,$fetchTypeDetailsSql);
                    $fetchTypeDetails = mysqli_fetch_assoc($fetchTypeResult);
                    $fullname = $fetchTypeDetails['full_name'];
                }
                ?>
                <!-- Form Section -->
                <form id="classForm" action="" method="post" class="bg-white shadow-lg rounded-lg p-6 w-full mt-6">
                    <h2 class="text-2xl font-semibold text-gray-700 text-center mb-4">Type Details</h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="typeShortName" placeholder="Type Short Name" value = "<?php echo $name; ?>"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" disabled>
                            
                            <input type="text" name="typeName" placeholder="Type Name" value="<?php echo $fullname; ?>"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none" >
                        </div>

                        <div class="text-md font-semibold text-gray-700">No Of Coaches :</div>
                        <?php
                         $countCoachesSql = "SELECT COUNT(*) AS total_coaches FROM coaches";
                         $countCoachesResult = mysqli_query($conn, $countCoachesSql);
                         $countCoachesRow = mysqli_fetch_assoc($countCoachesResult);
                         $totalCoaches = $countCoachesRow['total_coaches'];
                        ?>
                        
                        <div class="grid <?php echo 'grid-cols-' . $totalCoaches; ?> gap-4">
                            <?php
                               $coacheSql = "SELECT * from coaches";
                               $coachResult = mysqli_query($conn,$coacheSql);
                               while ($coach = mysqli_fetch_assoc($coachResult)){
                                  $noOfCoachPerClassSql = "SELECT {$coach['coach_short_name']} from train_type where name='$name'";
                                  $noOfCoachPerClassResult = mysqli_query($conn,$noOfCoachPerClassSql);
                                  $noOfCoachPerClass = mysqli_fetch_assoc($noOfCoachPerClassResult);
                                  echo "<input type='number' name='Coach[]' placeholder='{$coach['coach_short_name']}' value='{$noOfCoachPerClass[$coach['coach_short_name']]}' class='w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none'>";
                               }
                            ?>
                        </div>

                    </div>

                    <div class="flex justify-between mt-6 gap-4">
                        <button type="submit" name="submit"
                            class="w-1/2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 rounded-lg font-medium transition duration-300">
                            Submit
                        </button>
                        <a href="../types.php" class="w-1/2 bg-gray-500 hover:bg-gray-600 text-center text-white px-4 py-3 rounded-lg font-medium transition duration-300"><button type="button" name="cancel"
                            >
                            Cancel
                        </button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
