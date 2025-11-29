<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="availabletrain.js"></script>
</head>
<body class="p-6 bg-gray-100 min-h-screen">
<?php include 'nav.php'; ?>
 <div class='mt-10'>
<h1 class="text-2xl font-bold pb-4">Booking History</h1>
</div>
<div
      class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 min-h-screen"
    >
<?php
include 'connection.php';
if($_SESSION['loggedIn'] == false){
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
$pnrsql = "SELECT distinct(PNR) from passenger where username = '$username' ORDER BY PNR DESC";
$pnrresult = mysqli_query($conn,$pnrsql);


if(mysqli_num_rows($pnrresult)>0){
    while($pnrrow = mysqli_fetch_assoc($pnrresult)){
        $pnr = $pnrrow['PNR'];
        $ticketsql = "SELECT train_no, from_s_no, to_s_no, train_depa_date, coach_type, SUM(price) AS total_price, mobileno, email, status from passenger where PNR = '$pnr' and username = '$username'";
        $ticketresult = mysqli_query($conn,$ticketsql);
        $ticketdetails = mysqli_fetch_assoc($ticketresult);

        $train_no = $ticketdetails['train_no'];
        $date = $ticketdetails['train_depa_date'];
        $from_s_no = $ticketdetails['from_s_no'];
        $to_s_no = $ticketdetails['to_s_no'];
        $train_depa_date = $ticketdetails['train_depa_date'];
        $coach_type = $ticketdetails['coach_type'];
        $total_price = round($ticketdetails['total_price'],3);
        $mobile = $ticketdetails['mobileno'];
        $email = $ticketdetails['email'];
        $Status = $ticketdetails['status'];

        // Get train name
        $trainnamesql = "SELECT t_name from train_details where t_no = '$train_no'";
        $trainnameresult = mysqli_query($conn,$trainnamesql);
        $trainname = mysqli_fetch_assoc($trainnameresult)['t_name'];

        // Get souce and destination short name, day number, time
        $sourcedetailssql = "SELECT * from train_timing where train_no = '$train_no' and station_no = '$from_s_no'";
        $sourcedetailsresult = mysqli_query($conn,$sourcedetailssql);
        $sourcedetails = mysqli_fetch_assoc($sourcedetailsresult);

        $destinationdetailssql = "SELECT * from train_timing where train_no = '$train_no' and station_no = '$to_s_no'";
        $destinationdetailsresult = mysqli_query($conn,$destinationdetailssql);
        $destinationdetails = mysqli_fetch_assoc($destinationdetailsresult);

        $source_short_name = $sourcedetails['station_short_name'];
        $destination_short_name = $destinationdetails['station_short_name'];
        $source_day_no = $sourcedetails['day_no'];
        $destination_day_no = $destinationdetails['day_no'];
        $source_timing = $sourcedetails['departure_time'];
        $destination_timing = $destinationdetails['arrival_time'];

        // Get source and destination date
        $source_date = date("Y-m-d", strtotime($date . " +" . ($source_day_no - 1) . " day"));
        $destination_date = date("Y-m-d", strtotime($date . " +" . ($destination_day_no - 1) . " day"));

        // Get source and destination name
        $source_name_sql = "SELECT station_name from station_details where short_name = '$source_short_name'";
        $source_name_result = mysqli_query($conn,$source_name_sql);
        $source_name = mysqli_fetch_assoc($source_name_result)['station_name'];
        $destination_name_sql = "SELECT station_name from station_details where short_name = '$destination_short_name'";
        $destination_name_result = mysqli_query($conn,$destination_name_sql);
        $destination_name = mysqli_fetch_assoc($destination_name_result)['station_name'];

        // display source and destination date and time
        $source_date_display = date("D, d M", strtotime($source_date));
        $destination_date_display = date("D, d M", strtotime($destination_date));
        $source_time_display = date("H:i", strtotime($source_timing));
        $destination_time_display = date("H:i", strtotime($destination_timing));

        //select seat no

        $seat_deatils_sql = "SELECT coach_no, seat_no, seat_type, status from passenger where PNR = '$pnr'";
        $seat_deatils_result = mysqli_query($conn,$seat_deatils_sql);

        $seat_array = [];
        while($seat_details = mysqli_fetch_assoc($seat_deatils_result)){
            array_push($seat_array, [
                'coach_no' => $seat_details['coach_no'],
                'seat_no' => $seat_details['seat_no'],
                'seat_type' => $seat_details['seat_type'],
                'status' => $seat_details['status']
            ]);
        }

    


        $source_datetime = date("Y-m-d H:i", strtotime($source_date . " " . $source_timing));
        $destination_datetime = date("Y-m-d H:i", strtotime($destination_date . " " . $destination_timing));
        $current_datetime = date("Y-m-d H:i");
        if($Status == "cancelled"){
                $status = "Cancelled";
        }else{
            if($source_datetime > $current_datetime){
                $status = "Upcoming";
            }else if($source_datetime < $current_datetime && $destination_datetime > $current_datetime){
                $status = "Ongoing";
            }else{
                $status = "Completed";
            }
        }


      echo "<div class='bg-white p-6 rounded-lg flex flex-col h-[420px]'>";
        echo "<div class='flex gap-2'>
        <div class='font-semibold text-lg'>PNR NO :</div>
        <div class='text-lg'>".$pnr."</div>
        </div>";
         echo "<div class='flex justify-between gap-4'>";
         echo "<h2 class='font-bold text-lg'>".$train_no."</h2>";
         echo "<h2 class='font-bold text-lg truncate'>".$trainname."</h2>";

         echo "<div class='flex flex-col'>";
        if($status == "Cancelled"){
            echo "<h2 class='text-sm text-red-800 bg-red-500 py-1 px-2 rounded-3xl w-fit h-fit'>Cancelled</h2>";
        }else if($status == "Upcoming"){
            echo "<h2 class='text-sm  text-yellow-800 bg-yellow-500 py-1 px-2 rounded-3xl w-fit h-fit'>Upcoming</h2>";
        }else if($status == "Ongoing"){
            echo "<h2 class='text-sm  text-green-800 bg-green-500 py-1 px-2 rounded-3xl w-fit h-fit'>Ongoing</h2>";
        }else{
            echo "<h2 class='text-sm   text-blue-800 bg-blue-500 py-1 px-2 rounded-3xl w-fit h-fit'>Completed</h2>";
        }

        // if($cancelled){
        //     echo "<h2 class='text-sm text-red-800 bg-red-500 py-1 px-2 rounded-3xl w-fit h-fit'>".$no_of_seats_cancelled." cancel</h2>";
        // }
        echo "</div>";
        echo "</div>";
        echo "<div class='flex justify-between mt-2 font-semibold'>
          <div>Source</div>
          <div>Destination</div>
        </div>";

        echo "<div class='flex justify-between'>
          <div>".$source_name ."</div>
          <div>".$destination_name."</div>
        </div>";

        echo "<div class='flex justify-between text-sm'>
          <div>".$source_date_display."</div>
          <div>".$destination_date_display."</div>
        </div>";

        echo "<div class='flex justify-between text-sm'>
          <div>".$source_time_display."</div>
          <div>".$destination_time_display."</div>
        </div>";

        echo "<div class='flex justify-between mt-1 font-semibold'>
          <div>Coach Type</div>
          <div>Total Price</div>
        </div>";

        echo "<div class='flex justify-between'>
          <div>".$coach_type ."</div>
          <div>".$total_price."</div>
        </div>";

        echo "<div class='mt-2 font-semibold'>Seats :</div>";
        echo "<table class='border border-black text-[7px] text-center'>
        <thead>
            <tr>
                <th class='border border-black bg-gray-200 '>Coach</th>";
                foreach ($seat_array as $seat) {
                    echo "<td class='border border-black '>".$seat['coach_no']."</td>";
                }
            echo "</tr>
        </thead>
        <tbody>
            <tr>
                <th class='border border-black  bg-gray-200'>Seat No</th>";
                foreach ($seat_array as $seat) {
                    echo "<td class='border border-black '>".$seat['seat_no']."</td>";
                }
            echo "</tr>
            <tr>
                <th class='border border-black  bg-gray-200'>Seat Type</th>";
                foreach ($seat_array as $seat) {
                    echo "<td class='border border-black '>".$seat['seat_type']."</td>";
                }
            echo "</tr>
            <tr>
                <th class='border border-black  bg-gray-200'>Status</th>";
                foreach ($seat_array as $seat) {
                    echo "<td class='border border-black '>".$seat['status']."</td>";
                }
            echo "</tr>
        </tbody>
      </table>";

      echo "<div class='flex justify-between mt-2 gap-4 text-sm'>
          <div class='flex flex-col'>
          <div class='font-semibold'>Mobile Number</div>
          <div>".$mobile ."</div>
          </div>
          <div class='flex flex-col text-right'>
          <div class='font-semibold'>Email</div>
          <div>".$email."</div>
          </div>
        </div>";

    //     echo "<div class='flex justify-between'>
    //     <div>".$mobile ."</div>
    //     <div>".$email."</div>
    //   </div>";

     echo "<div class='flex justify-between text-sm'>";
     echo "<a href='genratePDF.php?PNR=" . $pnr . "'>
     <button class='bg-blue-500 text-white px-4 py-1 rounded-lg hover:bg-blue-600 transition flex items-center gap-2 mt-2'>
         Download PDF
     </button>
   </a>";
    if($status == "Upcoming" || $status == "Ongoing"){
    echo "<a href='mail.php?PNR=" . $pnr . "&bookinghistory=true'>
        <button class='bg-green-500 text-white px-4 py-1 rounded-lg hover:bg-green-600 transition flex items-center gap-2 mt-2'>
            Send Email
        </button>
      </a>";
    }
    if($status == "Upcoming"){
        echo "<a href='cancel_ticket_form.php' class='bg-red-500 text-white px-4 py-1 rounded-lg hover:bg-red-600 transition mt-2'>
        <button >Cancel</button>
        </a>";
    }
       echo "</div>";
       echo "</div>";
    }
}else{
    echo "<div class='flex flex-col'>
    <h3 class='text-xl font-bold mb-1'>No Booking History</h3>
    <p class='text-gray-600'>You have not made any bookings yet.</p>
    </div>";
}
?>

<?php
if (isset($_GET['mailstatus']) && $_GET['mailstatus'] == 'success' && isset($_GET['email'])) {
    $email = htmlspecialchars($_GET['email']);
    echo "<div id='customDialog' class='dialog-box'>
            <div class='dialog-content'>
                <p id='message'>📨 Sending email to <strong>$email</strong>...</p>
                <span id='successIcon' style='display: none; font-size: 40px; color: green;'>✔️</span>
            </div>
          </div>
          <script>
            setTimeout(() => {
                document.getElementById('message').innerText = '✅ Email sent successfully!';
                document.getElementById('successIcon').style.display = 'block';
            }, 2000);

            setTimeout(() => {
                window.location.href = 'bookinghistory.php';
            }, 2500);
          </script>
          <style>
            .dialog-box {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .dialog-content {
                background: white;
                width: 300px; height: 300px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                border-radius: 20px;
                box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
                font-size: 18px;
                text-align: center;
                padding: 20px;
            }
          </style>";
}
?>



</body>
</html>