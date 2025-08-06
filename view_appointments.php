<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
include 'db.php';

$doctor_id = $_GET['doctor_id'];

// Fetch doctor name
$doc = $conn->query("SELECT name FROM doctors WHERE id = $doctor_id")->fetch_assoc();
$app = $conn->query("SELECT * FROM appointments WHERE doctor_id = $doctor_id ORDER BY date, time");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Appointments - <?= htmlspecialchars($doc['name']) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h3>Appointments for Dr. <?= htmlspecialchars($doc['name']) ?></h3>
  <?php if ($app->num_rows == 0): ?>
    <div class="alert alert-info mt-3">No appointments found.</div>
  <?php else: ?>
    <table class="table table-bordered table-striped mt-3">
      <thead class="thead-dark">
        <tr>
          <th>Date</th>
          <th>Time</th>
          <th>Patient Name</th>
          <th>Phone</th>
          <th>Issue</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $app->fetch_assoc()): ?>
          <tr>
            <td><?= $row['date'] ?></td>
            <td><?= $row['time'] ?></td>
            <td><?= htmlspecialchars($row['patient_name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['issue']) ?></td>
            <td>
              <form action="delete_appointment.php" method="post" onsubmit="return confirm('Delete this appointment?')">
                <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="doctor_id" value="<?= $doctor_id ?>">
                <button class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <a href="admin_panel.php" class="btn btn-secondary mt-3">Back to Admin Panel</a>
</div>
</body>
</html>
