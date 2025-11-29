
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="availabletrain.js"></script>
<style>
 
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
</style>
<script>
  history.pushState(null, "", location.href);
  window.onpopstate = function () {
    history.pushState(null, "", location.href);
  };
</script>

</head>
<body>
 
  <div class="h-screen w-screen flex flex-row gap-3 py-3 px-5 ">
    <div class="w-full h-full bg-blue-300  rounded-lg flex flex-col scrollbar gap-3 p-5 items-center shadow-md overflow-y-auto">
      <?php
      require 'connection.php';

      session_start();
      

      if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['searchtrain'])) {
              if(isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] == true){
                $username = $_SESSION['username'];
                $loggedIn = true;
              }else{
                $loggedIn = false;
              }
              session_unset();
              if($loggedIn){
                $_SESSION['loggedIn'] = true;
                $_SESSION['username'] = $username;
              }else{
                $_SESSION['loggedIn'] = false;
              }
              $_SESSION['source'] = $_GET['source'] ;
              $_SESSION['destination'] = $_GET['destination'];
              $_SESSION['date'] = $_GET['date'] ;
              $_SESSION['class'] = $_GET['class'];
      }
      if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['booktrain'])){
        $_SESSION['trainno'] = $_GET['trainno'];
        $_SESSION['coach_type'] = $_GET['booktrain'] ;
        unset($_SESSION['compartment']);
      }

      if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['compartment'])){
        $_SESSION['compartment'] = $_GET['compartment'] ;
        if(isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] == false){
          header("Location: login.php");
          exit();
        }
      }

        $source = $_SESSION['source'];
        $destination = $_SESSION['destination'];
        $journydate = $_SESSION['date'];
        $class = $_SESSION['class'];

        $availabletrain = "SELECT t.* from train_details as t, train_timing as tt where tt.station_short_name = '$source' AND t.t_no = tt.train_no 
        INTERSECT
         SELECT t.* from train_details as t, train_timing as tt where tt.station_short_name = '$destination' AND t.t_no = tt.train_no ";
        $availabletrainresult = mysqli_query($conn,$availabletrain);
        
        echo "<div class='w-full availabletrains max-w-4xl flex flex-col gap-5 p-4 bg-white rounded-lg shadow-md '>";
        while($trains = mysqli_fetch_assoc($availabletrainresult)){

          $sourcestationno = "SELECT * From train_timing WHERE station_short_name = '$source' AND train_no = " . $trains['t_no'] . " ";
          $destinationstationno = "SELECT * From train_timing WHERE station_short_name = '$destination' AND train_no = " . $trains['t_no'] . " ";
          $sourcestationnoresult = mysqli_query($conn,$sourcestationno);
          $destinationstationnoresult = mysqli_query($conn,$destinationstationno);
          $sourcestation = mysqli_fetch_assoc($sourcestationnoresult);
          $destinationstation = mysqli_fetch_assoc($destinationstationnoresult);
          if($sourcestation['station_no'] <$destinationstation['station_no']){

              $noofdaysource = "SELECT day_no FROM train_timing WHERE train_no = " . $trains['t_no'] . " AND station_short_name=  '$source' ";
              $noofdaydestination = "SELECT day_no FROM train_timing WHERE train_no = " . $trains['t_no'] . " AND station_short_name=  '$destination' ";
              $noofdaysourceresult = mysqli_query($conn,$noofdaysource);
              $noofdaydestinationresult = mysqli_query($conn,$noofdaydestination);
              $noofdays = mysqli_fetch_assoc($noofdaysourceresult);
              $noofdayd = mysqli_fetch_assoc($noofdaydestinationresult);

          

              $trainarrivaldate = date("Y-m-d", strtotime($journydate . " -".$noofdays['day_no']-1 ."day"));
              $sourcedate = date("Y-m-d", strtotime($trainarrivaldate . " +".$noofdays['day_no']-1 ."day"));
              $destinationdate = date("Y-m-d", strtotime($trainarrivaldate . " +".$noofdayd['day_no']-1 ."day"));
              $dayofarrival = date("l",strtotime($trainarrivaldate));
              $_SESSION['trainarrivaldate'] = $trainarrivaldate;

              $trainbaseonday = "SELECT train_id FROM train_days WHERE train_id = '" . $trains['t_no'] . "' AND day IN ('$dayofarrival')";
              $trainbaseondayresult = mysqli_query($conn,$trainbaseonday);
              $sourcefullnamesql = "SELECT station_name FROM station_details WHERE short_name = '$source'";
              $destinationfullnamesql = "SELECT station_name FROM station_details WHERE short_name = '$destination'";
              $sourcefullnamesqlresult = mysqli_query($conn,$sourcefullnamesql);
              $destinationfullnamesqlresult = mysqli_query($conn,$destinationfullnamesql);
              $sourcefullname = mysqli_fetch_assoc($sourcefullnamesqlresult);
              $destinationfullname = mysqli_fetch_assoc($destinationfullnamesqlresult);

                  if(mysqli_num_rows($trainbaseondayresult)>0){

                    if($class == "All"){
                      echo "<div class='w-full max-w-4xl  p-4 bg-white rounded-lg shadow-md '>";
                      echo " <div class='flex justify-between border-b pb-2'>";
                       echo "<div class='text-lg font-semibold'>" . $trains['t_no'] . "</div>";
                       echo " <div class='text-md text-gray-600'>". $trains ['t_name']."</div>";
                      echo "</div>";

                      echo "<div class='flex justify-between mt-2'>
                      <div class='text-left'>
                      <div class='text-gray-700 font-medium text-sm'>Departure</div>
                      <div class='font-semibold text-sm'>".$sourcefullname['station_name']."</div>
                      <div class='text-gray-600 text-sm'>".$sourcestation['departure_time']."</div>
                      <div class='text-xs text-gray-500'>".date('D, d M', strtotime($sourcedate))."</div>
                      </div>
                      <div class='text-right'>
                      <div class='text-gray-700 font-medium text-sm'>Arrival</div>
                      <div class='font-semibold text-sm'>".$destinationfullname['station_name']."</div>
                      <div class='text-gray-600 text-sm'>".$destinationstation['arrival_time']."</div>
                      <div class='text-xs text-gray-500'>".date('D, d M', strtotime($destinationdate))."</div>
                      </div>
                      </div>";
                      $sql = "SELECT * FROM coaches";
                      $result = mysqli_query($conn, $sql);
                      if(mysqli_num_rows($result)>0){
                        echo "<div class='mt-2'>
                         <h2 class='text-md font-semibold text-gray-800 mb-2'>
                         Available Coaches
                         </h2>
                          <div class='grid grid-cols-3 gap-3'>";
                       while ($coach = mysqli_fetch_assoc($result)) {
                        $coach_column = mysqli_real_escape_string($conn, $coach['coach_short_name']);
                        $sql2 = "SELECT tt.$coach_column FROM train_details AS td JOIN train_type AS tt ON td.type = tt.type_id WHERE td.t_no = " . $trains['t_no'] . " AND tt.$coach_column > 0";
                        $result2 = mysqli_query($conn, $sql2);
                        
                        if (mysqli_num_rows($result2) > 0) {
                          $noofcoach = mysqli_fetch_assoc($result2);
                          echo "<div class='p-2 bg-gray-100 rounded-md shadow-sm text-left'>
                          <a class='availablecoach' href='?trainno=" . $trains['t_no'] . "&booktrain=" . $coach['coach_short_name'] . "'>" . $coach['coach_short_name'] . "</a>
                          </div>";
                          
                        }
                       }
                       echo "</div></div>";
                      }
                      echo "</div>";
                    }else{
                      $trainbaseonclass = "SELECT td.t_no 
                     FROM train_details AS td
                     JOIN train_type AS tt ON td.type = tt.type_id
                     WHERE td.t_no = " . $trains['t_no'] . " 
                     AND tt.$class > 0";
                      $trainbaseonclassresult = mysqli_query($conn,$trainbaseonclass);

                      if(mysqli_num_rows($trainbaseonclassresult)>0){
                        echo "<div class='w-full max-w-4xl  p-4 bg-white rounded-lg shadow-md '>";
                        echo " <div class='flex justify-between border-b pb-2'>";
                       echo "<div class='text-lg font-semibold'>" . $trains['t_no'] . "</div>";
                       echo " <div class='text-md text-gray-600'>". $trains ['t_name']."</div>";
                      echo "</div>";

                      echo "<div class='flex justify-between mt-2'>
                      <div class='text-left'>
                      <div class='text-gray-700 font-medium text-sm'>Departure</div>
                      <div class='font-semibold text-sm'>".$sourcefullname['station_name']."</div>
                      <div class='text-gray-600 text-sm'>".$sourcestation['departure_time']."</div>
                      <div class='text-xs text-gray-500'>".date('D, d M', strtotime($sourcedate))."</div>
                      </div>
                      <div class='text-right'>
                      <div class='text-gray-700 font-medium text-sm'>Arrival</div>
                      <div class='font-semibold text-sm'>".$destinationfullname['station_name']."</div>
                      <div class='text-gray-600 text-sm'>".$destinationstation['arrival_time']."</div>
                      <div class='text-xs text-gray-500'>".date('D, d M', strtotime($destinationdate))."</div>
                      </div>
                      </div>";
  
                      $sql = "SELECT * FROM coaches";
                      $result = mysqli_query($conn, $sql);
                      if(mysqli_num_rows($result)>0){
                        echo "<div class='mt-2'>
                         <h2 class='text-md font-semibold text-gray-800 mb-2'>
                         Available Coaches
                         </h2>
                          <div class='grid grid-cols-3 gap-3'>";
                       while ($coach = mysqli_fetch_assoc($result)) {
                        $coach_column = mysqli_real_escape_string($conn, $coach['coach_short_name']);
                        $sql2 = "SELECT tt.$coach_column FROM train_details AS td JOIN train_type AS tt ON td.type = tt.type_id WHERE td.t_no = " . $trains['t_no'] . " AND tt.$coach_column > 0";
                        $result2 = mysqli_query($conn, $sql2);
                        
                        if (mysqli_num_rows($result2) > 0) {
                          $noofcoach = mysqli_fetch_assoc($result2);
                          echo "<div class='p-2 bg-gray-100 rounded-md shadow-sm text-left'>
                          <a class='availablecoach' href='?trainno=" . $trains['t_no'] . "&booktrain=" . $coach['coach_short_name'] . "'>" . $coach['coach_short_name'] . "</a>
                          </div>";
                          
                        }
                       }
                       echo "</div></div>";
                      }
                      echo "</div>";
                    }

                  }
           }
        }
      }
      echo "</div>";
      ?>
    </div>
    

    <div class="<?php if(!isset($_SESSION['coach_type'])) { echo "hidden"; } ?> w-1/3 h-full bg-blue-100 rounded-lg flex flex-col gap-3 p-5 shadow-md">
    <div>
        <?php 
        if (isset($_SESSION['coach_type']) || isset($_SESSION['compartment'])) {
            $trainno = $_SESSION['trainno'];
            $selected_coach = $_SESSION['coach_type'];
            
            $selecttrain = "SELECT * FROM train_details WHERE t_no = '$trainno'";
            $selecttrainresult = mysqli_query($conn, $selecttrain);
            $train = mysqli_fetch_assoc($selecttrainresult);

            $trainname = $train['t_name'];
            $traintype = $train['type'];

            $selectcoach = "SELECT * FROM coaches WHERE coach_short_name = '$selected_coach'";
            $selectcoachresult = mysqli_query($conn, $selectcoach);
            $coach_details = mysqli_fetch_assoc($selectcoachresult);

            $coach_type = $coach_details['coach_type'];
            $totalcompartment = $coach_details['compartment'];
            $rightSideSeat = $coach_details['rightside'];
            $leftSideSeat = $coach_details['leftside'];
            $totalseatpercoach = $totalcompartment * ($rightSideSeat + $leftSideSeat);
            $coachname = $coach_details['coach_full_name'];

            $noofcoaches = "SELECT * FROM train_type WHERE type_id = '$traintype'";
            $noofcoachesresult = mysqli_query($conn, $noofcoaches);
            $coach = mysqli_fetch_assoc($noofcoachesresult);

            $coachesofno = $coach[$selected_coach];
            $totalseat = $coachesofno * $totalseatpercoach;

            $from_s_no_sql = "SELECT * FROM train_timing WHERE train_no = '$trainno' AND station_short_name = '$source'";
            $to_s_no_sql = "SELECT * FROM train_timing WHERE train_no = '$trainno' AND station_short_name = '$destination'";

            $from_s_no_result = mysqli_query($conn, $from_s_no_sql);
            $to_s_no_result = mysqli_query($conn, $to_s_no_sql);

            $from_s_no = mysqli_fetch_assoc($from_s_no_result)['station_no'];
            $to_s_no = mysqli_fetch_assoc($to_s_no_result)['station_no'];
            $_SESSION['from_s_no'] = $from_s_no;
            $_SESSION['to_s_no'] = $to_s_no;

            $checkseat = "SELECT COUNT(*) as seat_count FROM passenger 
                        WHERE train_no = $trainno 
                        AND from_s_no < $to_s_no 
                        AND to_s_no > $from_s_no 
                        AND train_depa_date = '$trainarrivaldate' 
                        AND coach_type = '$selected_coach'";
            $checkseatresult = mysqli_query($conn, $checkseat);
            $seatcount = mysqli_fetch_assoc($checkseatresult);
            $availableseat = $totalseat - $seatcount['seat_count'];

            echo " <div class='flex justify-between border-b pb-2 gap-3'>";
            echo "<div class='text-lg font-semibold'>" . $trainno . "</div>";
            echo " <div class='text-lg text-gray-800'>". $trainname."</div>";
            echo "</div>";
            echo "<div class='flex justify-between mt-2 gap-3'>
            <div class='text-left text-sm font-semibold'>Coach:</div>
            <div class='text-right text-sm text-gray-600 '>".$coachname."</div>
            </div>";
            echo "<div class='flex justify-between mt-2 gap-3'>
            <div class='text-left text-sm font-semibold'>Available Seat:</div>
            <div class='text-right text-sm text-gray-600 '>".$availableseat."</div>
            </div>";

            echo "<div class='grid grid-cols-{$coachesofno} gap-3 mt-2'>";
            for ($i = 1; $i <= $coachesofno; $i++) {
                echo "<form action='' method='GET'>
                <input type='submit' name='compartment' value='" . $coach_details['coach_sign'] . $i . "'>
              </form>";
            }
            echo "</div>";

            if (isset($_GET['compartment']) && isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] == true) {
                $compartment = $_SESSION['compartment'];
                $checkseatbycomp = "SELECT COUNT(*) as seat_count FROM passenger 
                            WHERE train_no = $trainno 
                            AND from_s_no < $to_s_no 
                            AND to_s_no > $from_s_no 
                            AND train_depa_date = '$trainarrivaldate' 
                            AND coach_no = '$compartment'";
                $checkseatresultbycomp = mysqli_query($conn, $checkseatbycomp);
                $seatcountbycomp = mysqli_fetch_assoc($checkseatresultbycomp);
                $availableseatcomp = $totalseatpercoach - $seatcountbycomp['seat_count'];

                $sourcedistancesql = "SELECT distance FROM train_timing WHERE train_no = $trainno AND station_no = $from_s_no";
                $destinationdistancesql = "SELECT distance FROM train_timing WHERE train_no = $trainno AND station_no = $to_s_no";
                $sourcedistanceresult = mysqli_query($conn, $sourcedistancesql);
                $destinationdistanceresult = mysqli_query($conn, $destinationdistancesql);
                $sourcedistance = mysqli_fetch_assoc($sourcedistanceresult);
                $destinationdistance = mysqli_fetch_assoc($destinationdistanceresult);
                $distance = $destinationdistance['distance'] - $sourcedistance['distance']; 

                $pricesql = "SELECT price FROM coaches WHERE coach_short_name = '$selected_coach'";
                $priceresult = mysqli_query($conn, $pricesql);
                $price = mysqli_fetch_assoc($priceresult);
                $price_value = $price['price'];
                $price_on_distence = $price_value * $distance;

                echo "<div class='flex justify-between border-t border-b border-gray-500 py-1 mt-2 gap-3'>
                <div class=''>
                <div class='text-left text-sm font-semibold'>Compartment:</div>
                <div class='text-left text-sm text-gray-600 coach'>".$compartment."</div>
                </div>
                <div>
                <div class='text-left text-sm font-semibold'>Available Seat:</div>
                <div class='text-right text-sm text-gray-600 '>".$availableseatcomp."</div>
                </div>
                </div>";

                echo "<div class='w-full overflow-y-auto max-h-64 scrollbar-thin scrollbar-thumb-gray-400 scrollbar-track-gray-200 border border-black rounded-lg mt-3 p-2'>";
                include 'setting.php';
               echo"</div>";

               echo "<div class='flex justify-between items-center  bg-gray-100 border rounded-lg border-black shadow-md mt-2 p-1 displaybookbtn'>
               <div class='text-sm font-semibold text-gray-800 grid grid-cols-3 gap-1 displayclickseat ml-2'></div>
               <div class='hidden oneseatprice'>$price_on_distence</div>
               <div class='mr-2'>
               <div class='text-sm font-semibold text-gray-800 text-center py-1 totalprice'></div>
               <div name='bookticket' class='bg-blue-500 text-white px-3 py-2  rounded cursor-pointer hover:bg-blue-600 leading-none bookticket'>
                   BOOK
               </div>
               </div>
           </div>";
            }
        }
      
        ?>
    </div>
</div>
  </div>
  <!-- Black background overlay -->
  <div class="top-1/2 left-1/2 hidden transform -translate-x-1/2 -translate-y-1/2 w-screen h-screen bg-black opacity-80 flex justify-center items-center absolute passengerdetails"></div>

<!-- White modal box -->
<div class="top-1/2 left-1/2 hidden transform -translate-x-1/2 -translate-y-1/2 w-1/3 h-auto bg-white rounded-lg flex flex-col gap-3 p-5 shadow-md absolute passengerdetails">
  <h2 class="text-lg font-bold mb-2">Enter Passenger Details</h2>
  <div id="passengerFormContainer"></div>

  <button id="closeBtn" class="absolute top-2 right-2 bg-red-500 px-2 py-1 text-white rounded">
    Cancel
  </button>
</div>
</body>



</html>
