<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
include 'db.php';

// Fetch all doctors
$doctors = $conn->query("SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel - Doctor Appointments</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">Admin Panel - Doctors Overview</h2>
  <a href="admin_logout.php" class="btn btn-danger float-right mb-3">Logout</a>

  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>#</th>
        <th>Doctor Name</th>
        <th>Email</th>
        <th>Subscription Ends</th>
        <th>Appointments</th>
        <th>Schedule</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
      <?php while($doc = $doctors->fetch_assoc()): ?>
        <tr>
          <td><?= $doc['id'] ?></td>
          <td><?= htmlspecialchars($doc['name']) ?></td>
          <td><?= htmlspecialchars($doc['email']) ?></td>
          <td><?= $doc['subscription_end'] ?></td>
          <td>
            <a href="view_appointments.php?doctor_id=<?= $doc['id'] ?>" class="btn btn-sm btn-primary">View</a>
          </td>
          <td>
            <a href="view_schedule.php?doctor_id=<?= $doc['id'] ?>" class="btn btn-sm btn-info">View</a>
          </td>
          <td>
            <a href="delete_doctor.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Are you sure you want to delete this doctor and all their data?')">
               Delete
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
</div>
</body>
</html>
