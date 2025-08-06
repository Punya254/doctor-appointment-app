<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}
$doctor_name = $_SESSION['doctor_name'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Doctor Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h3>Welcome, Dr. <?php echo htmlspecialchars($doctor_name); ?></h3>
  <a href="set_schedule.php" class="btn btn-info mt-3">Set Weekly Schedule</a>
  <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>
</body>
</html>
