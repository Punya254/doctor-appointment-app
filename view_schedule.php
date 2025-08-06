<?php
include 'db.php';

$doctor_id = $_GET['doctor_id'];

$doc = $conn->query("SELECT name FROM doctors WHERE id = $doctor_id")->fetch_assoc();
$sched = $conn->query("SELECT * FROM doctor_schedule WHERE doctor_id = $doctor_id ORDER BY FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Schedule for <?= htmlspecialchars($doc['name']) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h3>Weekly Schedule - Dr. <?= htmlspecialchars($doc['name']) ?></h3>
  <?php if ($sched->num_rows == 0): ?>
    <p>No schedule available.</p>
  <?php else: ?>
    <table class="table table-bordered mt-3">
      <thead class="thead-dark">
        <tr>
          <th>Day</th>
          <th>Start Time</th>
          <th>End Time</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $sched->fetch_assoc()): ?>
          <tr>
            <td><?= $row['day'] ?></td>
            <td><?= $row['start_time'] ?></td>
            <td><?= $row['end_time'] ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <a href="admin_panel.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
