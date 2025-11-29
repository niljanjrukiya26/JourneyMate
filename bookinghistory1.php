<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php include 'nav.php' ?>
    <div class='mt-10'>
    <h1 class="text-2xl font-bold pb-4">Booking History</h1>
    </div>
    <div
    class="grid grid-cols-1 gap-6 min-h-screen">
    <?php
    include 'connection.php';
    if($_SESSION['loggedIn'] == false){
        header("Location: login.php");
        exit();
    }

    $username = $_SESSION['username'];
    $pnrsql = "SELECT distinct(PNR) from passenger where username = '$username' ORDER BY PNR DESC";
    $pnrresult = mysqli_query($conn,$pnrsql);
    while($pnrrow = mysqli_fetch_assoc($pnrresult)){
        $pnr = $pnrrow['PNR'];
        
    }
    ?>

    </div>
</body>
</html>