<?php
include '../connection.php';

// Fetch station list
$stations = [];
$fetchStationSql = "SELECT * FROM station_details";
$fetchStationResult = mysqli_query($conn, $fetchStationSql);
while ($station = mysqli_fetch_assoc($fetchStationResult)) {
  $stations[] = $station;
}

session_start(); // Keep session open for train data
$trainNo = $_SESSION['trainNo'] ?? '';
$trainName = $_SESSION['trainName'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
  $station_names = $_POST['station_name'];
  $station_numbers = $_POST['station_number'];
  $distances = $_POST['distance'];
  $arrival_times = $_POST['arrival_time'];
  $departure_times = $_POST['departure_time'];
  $day_numbers = $_POST['day_number'];

  foreach ($station_names as $index => $station_name) {
    $station_name = $station_names[$index];
    $station_number = $station_numbers[$index];
    $distance = $distances[$index];
    $arrival_time = $arrival_times[$index];
    $departure_time = $departure_times[$index];
    $day_number = $day_numbers[$index];

    $sql = "INSERT INTO train_timing (train_no,station_short_name, station_no, distance , arrival_time, departure_time, day_no) values ('$trainNo','$station_name','$station_number','$distance','$arrival_time','$departure_time','$day_number')";

    mysqli_query($conn, $sql);
  }

  header("Location: ../trains.php");
  exit();
  echo "<script>alert('Time schedule saved successfully!');</script>";
}
?>

<script>
  const stationOptions = <?php echo json_encode($stations); ?>;
</script>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Set Time Schedule</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen overflow-hidden">
<div class="flex h-full">

  <!-- Sidebar -->
  <?php include '../sidebar1.php'; ?>

  <!-- Main Content -->
  <div class="w-5/6 bg-gray-100 p-6 overflow-y-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Set Time Schedule</h1>

    <div class="bg-white shadow-md rounded p-4 mb-4">
      <h2 class="text-lg text-gray-700 font-medium">
        <?php
          echo "Train No: <span class='font-semibold text-blue-600'>$trainNo</span><br>";
          echo "Train Name: <span class='font-semibold text-blue-600'>$trainName</span>";
        ?>
      </h2>
    </div>

    <div class="mt-4 flex flex-row flex-wrap gap-4">
      <!-- Input for station count -->
      <div class="flex items-center gap-2">
        <input id="stationCount" type="number" placeholder="Enter number of stations"
               class="px-4 py-2 border rounded" min="1">
        <button onclick="addStationRows()" class="bg-green-500 text-white px-4 py-2 rounded">Go</button>
      </div>

      <!-- Input for insert position -->
      <div class="flex items-center gap-2">
        <input id="insertPosition" type="number" placeholder="Insert at position (e.g., 2)"
               class="px-4 py-2 border rounded" min="1">
        <button onclick="insertStation()" class="bg-yellow-500 text-white px-4 py-2 rounded">Insert Station</button>
      </div>
    </div>

    <!-- Table Wrapper -->
    <form action="" method="POST">
      <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
        <table class="table-auto min-w-full border-collapse">
          <thead>
          <tr class="bg-gray-200">
            <th class="p-3 w-24 border border-gray-300">Station Name</th>
            <th class="p-3 w-40 border border-gray-300">Station Number</th>
            <th class="p-3 w-20 border border-gray-300">Distance</th>
            <th class="p-3 w-20 border border-gray-300">Arrival Time</th>
            <th class="p-3 w-32 border border-gray-300">Departure Time</th>
            <th class="p-3 w-32 border border-gray-300">Day Number</th>
            <th class="p-3 w-24 border border-gray-300">Remove</th>
          </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>

      <!-- Submit Button -->
      <div class="mt-4">
        <button type="submit" name="submit" class="bg-indigo-600 text-white px-6 py-2 rounded">Submit</button>
      </div>
    </form>
  </div>
</div>

<script>
function addStationRows() {
  const count = parseInt(document.getElementById('stationCount').value);
  const tbody = document.querySelector('table tbody');
  tbody.innerHTML = '';

  for (let i = 1; i <= count; i++) {
    tbody.appendChild(createStationRow(i));
  }
}

function insertStation() {
  const position = parseInt(document.getElementById('insertPosition').value);
  const tbody = document.querySelector('table tbody');
  const rows = tbody.children;

  if (position < 1 || position > rows.length + 1) {
    alert("Invalid position");
    return;
  }

  const newRow = createStationRow(position, true);
  if (position === rows.length + 1) {
    tbody.appendChild(newRow);
  } else {
    tbody.insertBefore(newRow, rows[position - 1]);
  }

  updateStationNumbers();
}

function createStationRow(stationNumber, clear = false) {
  const row = document.createElement('tr');

  // Build <option> elements dynamically
  let optionsHtml = '<option value="">Select Station</option>';
  stationOptions.forEach(station => {
    optionsHtml += `<option value="${station.short_name}">${station.station_name}</option>`;
  });

  row.innerHTML = `
    <td class="border p-2">
      <select name="station_name[]" class="w-full border rounded px-2 py-1" ${clear ? '' : 'required'}>
        ${optionsHtml}
      </select>
    </td>
    <td class="border p-2">
      <input type="text" name="station_number[]" class="w-full border rounded px-2 py-1 bg-gray-100" value="${stationNumber}" readonly>
    </td>
    <td class="border p-2">
      <input type="number" name="distance[]" class="w-full border rounded px-2 py-1" step="any" ${clear ? '' : 'required'}>
    </td>
    <td class="border p-2">
      <input type="time" name="arrival_time[]" class="w-full border rounded px-2 py-1" ${clear ? '' : 'required'}>
    </td>
    <td class="border p-2">
      <input type="time" name="departure_time[]" class="w-full border rounded px-2 py-1" ${clear ? '' : 'required'}>
    </td>
    <td class="border p-2">
      <input type="number" name="day_number[]" class="w-full border rounded px-2 py-1" ${clear ? '' : 'required'}>
    </td>
    <td class="border p-2 text-center">
      <button type="button" onclick="removeRow(this)" class="bg-red-500 text-white px-2 py-1 rounded">Remove</button>
    </td>
  `;

  return row;
}

function removeRow(button) {
  const row = button.closest('tr');
  row.remove();
  updateStationNumbers();
}

function updateStationNumbers() {
  const tbody = document.querySelector('table tbody');
  const rows = tbody.children;
  for (let i = 0; i < rows.length; i++) {
    const input = rows[i].querySelector('input[name="station_number[]"]');
    input.value = i + 1;
  }
}
</script>

</body>
</html>
