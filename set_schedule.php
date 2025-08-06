<?php
session_start();
include 'db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}
$doctor_id = $_SESSION['doctor_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->query("DELETE FROM doctor_schedule WHERE doctor_id = $doctor_id");
    foreach ($_POST['day'] as $i => $day) {
        $start = $_POST['start'][$i];
        $end = $_POST['end'][$i];
        if (!empty($start) && !empty($end)) {
            $stmt = $conn->prepare("INSERT INTO doctor_schedule (doctor_id, day, start_time, end_time) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $doctor_id, $day, $start, $end);
            $stmt->execute();
        }
    }
    echo "<script>alert('Schedule saved!'); window.location.href='doctor_dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Set Schedule</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h3>Set Weekly Schedule</h3>
  <form method="post">
    <?php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    foreach ($days as $day) {
        echo "<div class='form-row mb-2'>
                <div class='col-3'><input type='text' class='form-control' name='day[]' value='$day' readonly></div>
                <div class='col'><input type='time' class='form-control' name='start[]'></div>
                <div class='col'><input type='time' class='form-control' name='end[]'></div>
              </div>";
    }
    ?>
    <button class="btn btn-success">Save Schedule</button>
  </form>
</div>
</body>
</html>
