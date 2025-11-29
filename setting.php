<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      .compartment {
        
        width: 250px;/* Increased height */
        display: flex;
        flex-direction: column;
        gap: 20px;    
        box-sizing: border-box; /* Prevents overflow */
        font-size: 10px;
      }

      .seat {
        width: 40px;
        height: 40px;
        border: 1px solid black;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
      }

      .subcompartment {
          display : flex;
      }

      .seat.available {
    background-color: white; /* Light Gray */
    color: black;
    cursor: pointer;
}

/* Booked (Dark Gray) */
.seat.booked {
    background-color: #A9A9A9; /* Dark Gray */
    color: white;
    cursor: not-allowed;
}

/* Clicked/Selected (Light Green) */
.seat.selected {
    background-color: #90EE90; /* Light Green */
    color: black;
    cursor: pointer;
    transform: scale(1.1); /* Slight pop effect */
}

      .leftseats {
        display: flex; 
        flex-direction: row;
      }
      .rightseats{
        margin-left: auto;
      }

      .up .seat{
        border-radius: 0px 0px 10px 10px;
      }

      .down .seat{
        border-radius:10px 10px 0px 0px;
      }
    </style>
    

</head>
<body>
    <div style="display:flex; align-items:center; justify-content:center">
<?php
function checkseatbook($seatno){
    global $conn, $trainno, $from_s_no, $to_s_no, $trainarrivaldate, $compartment;
    $checkseatbookedsql = "SELECT *  FROM passenger 
    WHERE train_no = $trainno 
    AND from_s_no < $to_s_no 
    AND to_s_no > $from_s_no 
    AND train_depa_date = '$trainarrivaldate' 
    AND coach_no = '$compartment'
    AND seat_no = $seatno";
    $checkseatbookedresult = mysqli_query($conn, $checkseatbookedsql);
    if(mysqli_num_rows($checkseatbookedresult) > 0){
        return true;
    }else{
        return false;
    }
}

$totalseats =$totalseatpercoach;
$leftSide = $leftSideSeat/2;
$rightSide = $rightSideSeat/2;
$totalSeatPerCompartment = $leftSideSeat+$rightSideSeat;
$no_of_compartments = $totalseats/$totalSeatPerCompartment;
$seatNo =1;
echo "<div class='w-[250px] text-[10px]  flex flex-col'>";
for($i=1; $i<=$no_of_compartments; $i++){
    echo "<div class='flex flex-col gap-7'>";
        echo "<div class='up flex flex-row justify-between '>";
        echo "<div class='leftSide flex flex-row'>";
        $seattype = 1;
        for($j = 1; $j <= $leftSide; $j++){
            echo "<div class='seat " . (checkseatbook($seatNo) ? 'booked' : 'available') . "  h-[50px] flex flex-col bg-gray-500 text-center'>";
            echo "<div class='seatno' id='$seatNo'>$seatNo</div>";
            if($leftSide == 1){
                echo "<div class='text-center text-[10px] seat_type'>Lower</div>";
            }
            if ($leftSide == 2){
                if($seattype == 2){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type '>Upper</div>";
                }else{
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Lower</div>";
                }
            }
            if($leftSide == 3){
                if($seattype == 3){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Upper</div>";
                }else if($seattype == 2){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Middle</div>";
                }else{
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Lower</div>";
                }
            }
            echo "</div>";
            $seatNo++;
        }
        echo "</div>";
        echo "<div class='rightSide flex flex-row'>";
        for($j = 1; $j <= $rightSide; $j++){
            echo "<div class='seat " . (checkseatbook($seatNo) ? 'booked' : 'available') . "  h-[50px] flex flex-col bg-gray-500 text-center'>";
            echo "<div class='seatno' id='$seatNo'>$seatNo</div>";
            echo "<div class='text-center text-[10px] seat_type'>S.Lower</div>";
            echo "</div>";
            $seatNo++;
        }
        echo "</div>";

        echo "</div>";
        echo "<div class='down flex flex-row justify-between'>";
        echo "<div class='leftSide flex flex-row'>";
        $seattype = 1;
        for($j = 1; $j <= $leftSide; $j++){
            echo "<div class='seat " . (checkseatbook($seatNo) ? 'booked' : 'available') . "  h-[50px] flex flex-col bg-gray-500 text-center'>"; 
            echo "<div class='seatno' id='$seatNo'>$seatNo</div>";
            if($leftSide == 1){
                echo "<div class='text-center text-[10px] seat_type'>Upper</div>";
            }
            if ($leftSide == 2){
                if($seattype == 2){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type '>Upper</div>";
                }else{
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Lower</div>";
                }
            }
            if($leftSide == 3){
                if($seattype == 3){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Upper</div>";
                }else if($seattype == 2){
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Middle</div>";
                }else{
                    $seattype++;
                    echo "<div class='text-center text-[10px] seat_type'>Lower</div>";
                }
            }
            echo "</div>";
            $seatNo++;
        }
        echo "</div>";
        echo "<div class='leftSide flex flex-row'>";
        for($j = 1; $j <= $rightSide; $j++){
            echo "<div class='seat " . (checkseatbook($seatNo) ? 'booked' : 'available') . "  h-[50px] flex flex-col bg-gray-500 text-center'>";
            echo "<div class='seatno' id='$seatNo'>$seatNo</div>";
            echo "<div class='text-center text-[10px] seat_type'>S.Upper</div>";
            echo "</div>";
            $seatNo++;
        }
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
echo "</div>";

?>
</div>
    
</body>

</html>
  