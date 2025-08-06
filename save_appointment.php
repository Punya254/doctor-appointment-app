<?php
include 'db.php';

$doctor_id = $_POST['doctor_id'];
$date = $_POST['date'];
$time = $_POST['time'];
$patient_name = $_POST['patient_name'];
$phone = $_POST['phone'];
$issue = $_POST['issue'];

$stmt = $conn->prepare("INSERT INTO appointments (doctor_id, date, time, patient_name, phone, issue) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssss", $doctor_id, $date, $time, $patient_name, $phone, $issue);
$stmt->execute();

echo "<script>alert('Appointment Booked Successfully!'); window.location.href='index.php';</script>";
