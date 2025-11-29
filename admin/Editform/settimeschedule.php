<?php
include '../connection.php';
session_start();

$trainNo = $_GET['edit'] ?? '';
if (!$trainNo) {
  echo "Train number not specified.";
  exit();
}

$trainName = $_SESSION['trainName'] ?? '';
if (!$trainName) {
  $result = mysqli_query($conn, "SELECT t_name FROM train_details WHERE t_no = '$trainNo'");
  if ($row = mysqli_fetch_assoc($result)) {
    $trainName = $row['t_name'];
    $_SESSION['trainName'] = $trainName;
  }
}

$stations = [];
$fetchStationSql = "SELECT * FROM station_details";
$fetchStationResult = mysqli_query($conn, $fetchStationSql);
while ($station = mysqli_fetch_assoc($fetchStationResult)) {
  $stations[] = $station;
}

$timings = [];
$timingQuery = "SELECT * FROM train_timing WHERE train_no = '$trainNo' ORDER BY station_no";
$timingResult = mysqli_query($conn, $timingQuery);
while ($row = mysqli_fetch_assoc($timingResult)) {
  $timings[] = $row;
}

// Fetch operating days
$fetchDaysSql = "SELECT `day` FROM train_days WHERE train_id = '$trainNo'";
$fetchDaysResult = mysqli_query($conn, $fetchDaysSql);
$fetchDays = [];
while ($fetchday = mysqli_fetch_assoc($fetchDaysResult)) {
  $fetchDays[] = $fetchday['day'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
  // Delete old train timing
  mysqli_query($conn, "DELETE FROM train_timing WHERE train_no = '$trainNo'");

  // Delete and insert new operating days
  mysqli_query($conn, "DELETE FROM train_days WHERE train_id = '$trainNo'");
  if (isset($_POST['days'])) {
    foreach ($_POST['days'] as $day) {
      $day = mysqli_real_escape_string($conn, $day);
      mysqli_query($conn, "INSERT INTO train_days (train_id, day) VALUES ('$trainNo', '$day')");
    }
  }

  // Insert updated train timing
  $station_names = $_POST['station_name'];
  $station_numbers = $_POST['station_number'];
  $distances = $_POST['distance'];
  $arrival_times = $_POST['arrival_time'];
  $departure_times = $_POST['departure_time'];
  $day_numbers = $_POST['day_number'];

  foreach ($station_names as $index => $station_name) {
    $station_number = $station_numbers[$index];
    $distance = $distances[$index];
    $arrival_time = $arrival_times[$index];
    $departure_time = $departure_times[$index];
    $day_number = $day_numbers[$index];

    $sql = "INSERT INTO train_timing (train_no, station_short_name, station_no, distance, arrival_time, departure_time, day_no) 
            VALUES ('$trainNo', '$station_name', '$station_number', '$distance', '$arrival_time', '$departure_time', '$day_number')";
    mysqli_query($conn, $sql);
  }

  header("Location: ../trains.php");
  exit();
}
?>

<script>const stationOptions = <?php echo json_encode($stations); ?>;</script>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Time Schedule</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen overflow-hidden">
<div class="flex h-full">

  <?php include '../sidebar1.php'; ?>

  <div class="w-5/6 bg-gray-100 p-6 overflow-y-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Time Schedule</h1>

    <div class="bg-white shadow-md rounded p-4 mb-4">
      <h2 class="text-lg text-gray-700 font-medium">
        <?php
          echo "Train No: <span class='font-semibold text-blue-600'>$trainNo</span><br>";
          echo "Train Name: <span class='font-semibold text-blue-600'>$trainName</span>";
        ?>
      </h2>
    </div>

    <form method="POST">
      <!-- Days Section -->
      <div class="bg-white shadow-md rounded p-4 my-4">
        <label class="block text-lg font-semibold text-gray-700 mb-2">Select Operating Days</label>
        <div class="flex flex-wrap gap-4 text-sm text-gray-800">
          <label class="flex items-center gap-2">
            <input type="checkbox" id="selectAll" class="accent-blue-500"> All
          </label>
          <?php
          $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
          foreach ($days as $day) {
            $checked = in_array($day, $fetchDays) ? 'checked' : '';
            echo "<label class='flex items-center gap-2'>
                    <input type='checkbox' name='days[]' value='$day' class='dayCheckbox accent-blue-500' $checked> $day
                  </label>";
          }
          ?>
        </div>
      </div>

      <!-- Insert Position -->
      <div class="flex items-center gap-2 mb-4">
        <input id="insertPosition" type="number" placeholder="Insert at position (e.g., 2)"
              class="px-4 py-2 border rounded" min="1">
        <button type="button" onclick="insertStation()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
          Insert Station
        </button>
      </div>

      <!-- Station Table -->
      <div class="mt-4 bg-white shadow-md rounded overflow-x-auto">
        <table class="table-auto min-w-full border-collapse">
          <thead>
          <tr class="bg-gray-200">
            <th class="p-3 border">Station Name</th>
            <th class="p-3 border">Station No</th>
            <th class="p-3 border">Distance</th>
            <th class="p-3 border">Arrival Time</th>
            <th class="p-3 border">Departure Time</th>
            <th class="p-3 border">Day Number</th>
          </tr>
          </thead>
          <tbody>
          <?php foreach ($timings as $row): ?>
            <tr class="hover:bg-gray-50">
              <td class="border p-2">
                <select name="station_name[]" class="w-full border rounded px-2 py-1" required>
                  <?php foreach ($stations as $station): ?>
                    <option value="<?= $station['short_name'] ?>" <?= $station['short_name'] === $row['station_short_name'] ? 'selected' : '' ?>>
                      <?= $station['station_name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td class="border p-2">
                <input type="text" name="station_number[]" class="w-full border rounded px-2 py-1 bg-gray-100" value="<?= $row['station_no'] ?>" readonly>
              </td>
              <td class="border p-2">
                <input type="number" name="distance[]" class="w-full border rounded px-2 py-1" value="<?= $row['distance'] ?>" required>
              </td>
              <td class="border p-2">
                <input type="time" name="arrival_time[]" class="w-full border rounded px-2 py-1" value="<?= $row['arrival_time'] ?>" required>
              </td>
              <td class="border p-2">
                <input type="time" name="departure_time[]" class="w-full border rounded px-2 py-1" value="<?= $row['departure_time'] ?>" required>
              </td>
              <td class="border p-2">
                <input type="number" name="day_number[]" class="w-full border rounded px-2 py-1" value="<?= $row['day_no'] ?>" required>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-6">
        <button type="submit" name="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded">
          Update Schedule
        </button>
      </div>
    </form>
  </div>
</div>
</body>

<script>
function insertStation() {
  const position = parseInt(document.getElementById('insertPosition').value) || 1;
  const tbody = document.querySelector('tbody');
  const rowCount = tbody.rows.length;

  const row = document.createElement('tr');
  row.classList.add("hover:bg-gray-50");
  row.innerHTML = `
    <td class="border p-2">
      <select name="station_name[]" class="w-full border rounded px-2 py-1" required>
        ${stationOptions.map(station => `
          <option value="${station.short_name}">${station.station_name}</option>
        `).join('')}
      </select>
    </td>
    <td class="border p-2">
      <input type="text" name="station_number[]" class="w-full border rounded px-2 py-1 bg-gray-100" value="${position}" readonly>
    </td>
    <td class="border p-2">
      <input type="number" name="distance[]" class="w-full border rounded px-2 py-1" required>
    </td>
    <td class="border p-2">
      <input type="time" name="arrival_time[]" class="w-full border rounded px-2 py-1" required>
    </td>
    <td class="border p-2">
      <input type="time" name="departure_time[]" class="w-full border rounded px-2 py-1" required>
    </td>
    <td class="border p-2">
      <input type="number" name="day_number[]" class="w-full border rounded px-2 py-1" required>
    </td>
  `;

  const insertIndex = Math.min(Math.max(position - 1, 0), rowCount);
  if (insertIndex >= rowCount) {
    tbody.appendChild(row);
  } else {
    tbody.insertBefore(row, tbody.children[insertIndex]);
  }

  updateStationNumbers();
}

function updateStationNumbers() {
  const rows = document.querySelectorAll('tbody tr');
  rows.forEach((tr, index) => {
    tr.querySelector('input[name="station_number[]"]').value = index + 1;
  });
}

// Select All days checkbox logic
document.getElementById('selectAll').addEventListener('change', function () {
  document.querySelectorAll('.dayCheckbox').forEach(cb => {
    cb.checked = this.checked;
  });
});
</script>
</html>
