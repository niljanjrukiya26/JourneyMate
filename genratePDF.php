<?php
require './fpdf186/fpdf.php';

if(isset($_GET['PNR'])) {
    include 'connection.php';
     $pnr = $_GET['PNR'] ;
     $ticketsql = "SELECT train_no, from_s_no, to_s_no, train_depa_date, coach_type, SUM(price) AS total_price, mobileno, email from passenger where PNR = '$pnr'";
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
     $source_date_display = date("d-M-Y", strtotime($source_date));
     $destination_date_display = date("d-M-Y", strtotime($destination_date));
     $source_time_display = date("H:i", strtotime($source_timing));
     $destination_time_display = date("H:i", strtotime($destination_timing));


     //full name of class
     $full_name_class_sql = "SELECT coach_full_name FROM coaches where coach_short_name = '$coach_type'";
     $full_name_class_result = mysqli_query($conn,$full_name_class_sql);
     $full_name_class = mysqli_fetch_assoc($full_name_class_result)['coach_full_name'];

     //Distance 
     $source_distance_sql = "SELECT distance from train_timing where train_no = $train_no and station_no = $from_s_no";
     $destination_distance_sql = "SELECT distance from train_timing where train_no = $train_no and station_no = $to_s_no";
     $source_distance_result = mysqli_query($conn,$source_distance_sql);
     $destination_distance_result = mysqli_query($conn,$destination_distance_sql);
     $source_distance = mysqli_fetch_assoc($source_distance_result)['distance'];
     $destination_distance = mysqli_fetch_assoc($destination_distance_result)['distance'];

     $distance = $destination_distance - $source_distance;

     //select seat no

     $seat_deatils_sql = "SELECT p_name,coach_no, seat_no, seat_type, status from passenger where PNR = '$pnr'";
     $seat_deatils_result = mysqli_query($conn,$seat_deatils_sql);

     $seat_array = [];
     $i = 1;
     while($seat_details = mysqli_fetch_assoc($seat_deatils_result)){
         array_push($seat_array, [
             'sr_no' => $i,
             'passenger_name' => $seat_details['p_name'],
             'coach_no' => $seat_details['coach_no'],
             'seat_no' => $seat_details['seat_no'],
             'seat_type' => $seat_details['seat_type'],
             'status' => $seat_details['status']
         ]);
         $i++;
     }


$pdf = new FPDF();
$pdf->AddPage('L', array(210, 150));
$pdf->SetLineWidth(1);
$pdf->Rect(5, 5, 200, 140, 'D');

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetFont('Times', 'B', 9);
$pdf->MultiCell(40, 10,'Booked from', 0, 'C');


$pdf->Image('img/boardingAt.png',$startX + 70, $startY,50,10);

// Move cursor back to the same Y position but next to previous cell
$pdf->SetXY($startX + 150, $startY);

// Third MultiCell (Blue Background)

$pdf->SetFont('Times', 'B', 9);
$pdf->MultiCell(40, 10,'To', 0, 'C');

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(40, 10,$source_name ." (". $source_short_name . ")", 0, 'C');

$pdf->SetXY($startX + 60, $startY);
$pdf->SetFont('Times', 'B', 9);
$pdf->MultiCell(70, 10,$source_name ." (". $source_short_name . ")", 0, 'C');

$pdf->SetXY($startX + 150, $startY);
$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(40, 10,$destination_name ." (". $destination_short_name . ")", 0, 'C');

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(40, 3,"Start Date* " . $source_date_display , 0, 'C');

$pdf->SetXY($startX + 60, $startY);
$pdf->SetFont('Times', 'B', 9);
$pdf->MultiCell(70, 3,"Departure* ". $source_time_display ." ". $source_date_display, 0, 'C');

$pdf->SetXY($startX + 150, $startY);
$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(40, 3,"Arrival* ". $destination_time_display ." " . $destination_date_display, 0, 'C');
$pdf->Ln();

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 
$pdf->SetLineWidth(1); // Bold border
$pdf->Line(5, $startY, 205, $startY);

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetFont('Times', 'B', 10);
$pdf->MultiCell(50, 10,'PNR', 0, 'C');

$pdf->SetXY($startX + 120, $startY);
$pdf->SetFont('Times', 'B', 10);
$pdf->MultiCell(70, 10,'Train No./Name', 0, 'C');

// $pdf->SetXY($startX + 150, $startY);
// $pdf->SetFont('Times', 'B', 10);
// $pdf->MultiCell(40, 10,'Class', 0, 'C');


$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 
$pdf->SetTextColor(100, 149, 237);  
$pdf->SetFont('Times', 'B', 11);
$pdf->MultiCell(50, 3,$pnr, 0, 'C');

$pdf->SetXY($startX + 120, $startY);
$pdf->SetFont('Times', 'B', 11);
$pdf->MultiCell(70, 3,$train_no ."/". $trainname, 0, 'C');

// $pdf->SetXY($startX + 150, $startY);
// $pdf->SetFont('Times', 'B', 11);
// $pdf->MultiCell(40, 3,'SLEEPER (SL)', 0, 'C');

$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetTextColor(0, 0, 0); 
$pdf->SetFont('Times', 'B', 10);
$pdf->MultiCell(50,10,'Class', 0, 'C');

$pdf->SetXY($startX + 120, $startY);
$pdf->SetFont('Times', 'B', 10);
$pdf->MultiCell(70, 10,'Distance', 0, 'C');

// $pdf->SetXY($startX + 150, $startY);
// $pdf->SetFont('Times', 'B', 10);
// $pdf->MultiCell(40, 10,'Booking Date', 0, 'C');


$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 

$pdf->SetTextColor(0, 0, 0); 
$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(50,3,$full_name_class ." (" .$coach_type .")", 0, 'C');

$pdf->SetXY($startX + 120, $startY);
$pdf->SetFont('Times', '', 9);
$pdf->MultiCell(70, 3,$distance ." KM", 0, 'C');

// $pdf->SetXY($startX + 150, $startY);
// $pdf->SetFont('Times', '', 9);
// $pdf->MultiCell(40,3,'20-Aug-2024 12:46:07 HRS', 0, 'C');
$pdf->MultiCell(0,1,'');
$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY(); 
$pdf->SetLineWidth(1); // Bold border
$pdf->Line(5, $startY, 205, $startY);


$pdf->SetX(10);
$pdf->SetTextColor(0, 0, 0); 
$pdf->SetFont('Times', 'B', 11);
$pdf->MultiCell(0,3,'');
$pdf->MultiCell(0,5,'Passenger Details', 0, 'L');
$pdf->SetLineWidth(0.7);
$pdf->Line(11, $pdf->GetY(), 40, $pdf->GetY());

$pdf->SetX(10);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Times', 'B',9);
$pdf->Cell(10,10,'SR NO',0,0,'L');
$pdf->Cell(5,10,'');
$pdf->Cell(80,10,'NAME',0,0,'L');
$pdf->Cell(20,10,'');
$pdf->Cell(10,10,'Coach No',0,0,'C');
$pdf->Cell(5,10,'');
$pdf->Cell(10,10,'Seat No',0,0,'C');
$pdf->Cell(5,10,'');
$pdf->Cell(15,10,'Type',0,0,'C');
$pdf->Cell(5,10,'');
$pdf->Cell(20,10,'Status',0,1,'C');

$passengers = [
    [1, "Nil Janjrukiya", "S1", "1", "Upper", "Confirmed"],
    [2, "Tanvir Patel", "S1", "2", "Lower", "Confirmed"],
    [3, "Jeel Barad", "S1", "3", "Middle", "Confirmed"],
    [4, "Aastha Patel", "S1", "4", "Upper", "Cancelled"],
    [5, "Saniya Masih", "S1", "5", "Lower", "Cancelled"],
    [6, "Nandni Parekh", "S1", "6", "Middle", "Cancelled"]
];

$pdf->SetFont('Times', '',9);
foreach ($seat_array as $passenger) {
$pdf->Cell(10,5,$passenger['sr_no'],0,0,'L');
$pdf->Cell(5,5,'');
$pdf->Cell(80,5,$passenger['passenger_name'],0,0,'L');
$pdf->Cell(20,5,'');
$pdf->Cell(10,5,$passenger['coach_no'],0,0,'C');
$pdf->Cell(5,5,'');
$pdf->Cell(10,5,$passenger['seat_no'],0,0,'C');
$pdf->Cell(5,5,'');
$pdf->Cell(15,5,$passenger['seat_type'],0,0,'C');
$pdf->Cell(5,5,'');
$pdf->Cell(20,5,$passenger['status'],0,1,'C');
}


$pdf->SetX(10);
$startX = $pdf->GetX(); 
$startY = $pdf->GetY()+1; 
$pdf->SetLineWidth(1); // Bold border
$pdf->Line(5, $startY, 205, $startY);

$pdf->SetX(10);
$pdf->SetTextColor(0, 0, 0); 
$pdf->SetFont('Times', 'B', 11);
$pdf->Ln(3,0);
$pdf->MultiCell(0,5,'Fare', 0, 'L');
$pdf->SetLineWidth(0.7);
$pdf->Line(11.5, $pdf->GetY(), 18.5, $pdf->GetY());
$pdf->SetFont('Times', '',9);
$pdf->MultiCell(0,10,"Total Price : " .$total_price,0,'L');


$pdf->Output('D','Train.pdf');

}
?>
