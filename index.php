<!DOCTYPE html>
<html>
<head>
  <title>Doctor Appointment Booking</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-image: url('images/medical-bg.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    .overlay {
      background-color: rgba(255, 255, 255, 0.9);
      padding: 50px;
      border-radius: 10px;
      margin-top: 100px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="overlay text-center">
      <h1 class="mb-4">Doctor Appointment Booking System</h1>
      <a href="doctor_login.php" class="btn btn-primary m-2">Doctor Login</a>
      <a href="subscribe.php" class="btn btn-success m-2">Doctor Subscription</a>
      <a href="select_doctor.php" class="btn btn-info m-2">Book an Appointment</a>
      <a href="admin_login.php" class="btn btn-dark m-2">Admin Panel</a>
    </div>
  </div>
</body>
</html>
