<?php
session_start();
include 'db.php';

$doctors = $conn->query("SELECT * FROM doctors WHERE subscription_end >= CURDATE()");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Select Doctor</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <script>
    function showBookingForm(email) {
      window.location.href = 'book_appointment.php?doctor_email=' + encodeURIComponent(email);
    }
  </script>
</head>
<body>
<div class="container mt-5">
  <h3>Select a Doctor to Book Appointment</h3>
  <?php if ($doctors->num_rows == 0): ?>
    <div class="alert alert-warning">No doctors available for booking right now.</div>
  <?php else: ?>
    <div class="list-group">
      <?php while ($doc = $doctors->fetch_assoc()): ?>
        <button onclick="showBookingForm('<?= $doc['email'] ?>')" class="list-group-item list-group-item-action">
          Dr. <?= htmlspecialchars($doc['name']) ?> (<?= $doc['email'] ?>)
        </button>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
  <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
</div>
</body>
</html>
