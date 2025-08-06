<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $end_date = $_POST["end_date"];

    $stmt = $conn->prepare("SELECT id FROM doctors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        echo "<script>alert('Doctor already subscribed!'); window.location.href='index.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO doctors (name, email, password, subscription_end) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $end_date);
    if ($stmt->execute()) {
        echo "<script>alert('Subscription successful!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error occurred.'); window.location.href='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Doctor Subscription</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"></head>
<body><div class="container mt-5">
<h2>Doctor Subscription</h2>
<form method="post">
  <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
  <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
  <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
  <input type="date" name="end_date" class="form-control mb-2" required>
  <button class="btn btn-warning">Subscribe</button>
</form></div></body></html>
