<?php
if(isset($_GET['home'])){
  $username = $_SESSION['username'];
  session_unset();
  session_destroy();
  $_SESSION['loggedIn'] = true;
  $_SESSION['username'] = $username;
  header("Location: index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Confirmation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      body {
        background-color: #3b82f6; /* Blue background */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        overflow: hidden;
      }
      .background-text {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        font-size: 28px; /* Increased font size */
        font-weight: bold;
        color: rgba(255, 255, 255, 0.1);
        text-transform: uppercase;
        pointer-events: none;
        z-index: 0;
        display: grid;
        grid-template-columns: repeat(6, 1fr); /* 6 columns */
        grid-template-rows: repeat(6, 1fr); /* 6 rows */
        gap: 20px;
        padding: 40px;
        text-align: center;
      }
    </style>
  </head>
  <body>
    <!-- Background Text -->
    <div class="background-text">
      <script>
        const backgroundDiv = document.querySelector(".background-text");
        for (let i = 0; i < 36; i++) {
          const span = document.createElement("span");
          span.textContent = "JourneyMate";
          backgroundDiv.appendChild(span);
        }
      </script>
    </div>

    <!-- Confirmation Box -->
    <div class="relative bg-white px-8 py-4 rounded-2xl shadow-lg min-w-[500px] z-10 text-gray-800">
      <div class="flex justify-center">
        <svg
          class="w-16 h-16 text-green-500"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      <h2 class="text-2xl font-semibold text-center">Booking Confirmed!</h2>
      <p class="text-gray-600 text-center">Your ticket has been successfully booked.</p>

      <!-- PHP Code for Train Details -->
      <div class="mt-4">
        <?php 
          include 'connection.php';
          session_start();
          
          $train_no = $_SESSION['trainno'];
          $source = $_SESSION['source'];
          $destination = $_SESSION['destination'];
          $journydate = $_SESSION['trainarrivaldate'];
          $coach_type = $_SESSION['coach_type'];

          $traindetailssql = "SELECT * FROM train_details WHERE t_no = $train_no";
          $traindetailsresult = mysqli_query($conn, $traindetailssql);
          $traindetails = mysqli_fetch_assoc($traindetailsresult);

          $sourcetiming = "SELECT * FROM train_timing WHERE train_no = $train_no AND station_short_name= '$source' ";
          $destinationtiming = "SELECT * FROM train_timing WHERE train_no = $train_no AND station_short_name= '$destination' ";

          $sourcetimingresult = mysqli_query($conn, $sourcetiming);
          $destinationtimingresult = mysqli_query($conn, $destinationtiming);
          $noofdays = mysqli_fetch_assoc($sourcetimingresult);
          $noofdayd = mysqli_fetch_assoc($destinationtimingresult);

          $trainarrivaldate = date("Y-m-d", strtotime($journydate . " -" . ($noofdays['day_no'] - 1) . " day"));
          $sourcedate = date("Y-m-d", strtotime($trainarrivaldate . " +" . ($noofdays['day_no'] - 1) . " day"));
          $destinationdate = date("Y-m-d", strtotime($trainarrivaldate . " +" . ($noofdayd['day_no'] - 1) . " day"));

          echo "<div class='flex font-bold text-xl'>
            <div>".$train_no."</div>
            <div class='ml-4'>".$traindetails['t_name']."</div>
          </div>
          <div class='flex justify-between font-semibold mt-2'>
            <div>Source</div>
            <div>Destination</div>
          </div> 
          <div class='flex justify-between'>
            <div>".$source."</div>
            <div>".$destination."</div>
          </div> 
          <div class='flex justify-between'>
            <div>".$noofdays['departure_time']."</div>
            <div>".$noofdayd['arrival_time']."</div>
          </div>
          <div class='flex justify-between'>
            <div>".date('D, d M', strtotime($sourcedate))."</div>
            <div>".date('D, d M', strtotime($destinationdate))."</div>
          </div>
          <div class='mt-1 font-semibold seats'></div>
          </div>";
        ?>

        <!-- Display Seat Numbers -->
        <script>
  let seatNumbers = JSON.parse(localStorage.getItem("selectedSeats")) || [];

  if (seatNumbers.length > 0) {
    // Format seat as "Coach/SeatNo" (e.g., "S1/1")
    let formattedSeats = seatNumbers.map(seat => `${seat.coach}/${seat.seatNo}`);
    document.querySelector(".seats").innerText = "Seat No: " + formattedSeats.join(", ");
  }
</script>

        <!-- Buttons -->
        <div class="mt-6 justify-center flex flex-row gap-3">
          <a href="confirmmassege.php?home='home'" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">Go to Home</a>
          <a href="genratePDF.php?PNR=<?php echo $_SESSION['pnr']; ?>">
            <button class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
              Download PDF
            </button>
          </a>
        </div>

        <p class="text-lg text-center font-medium mt-6">Thank you for choosing <span class="text-blue-500 font-bold">JourneyMate</span>! 🚀</p>
      </div>
    </div>
  </body>
</html>
