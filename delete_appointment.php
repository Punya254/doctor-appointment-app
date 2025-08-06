<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
include 'db.php';

$id = $_POST['appointment_id'];
$doctor_id = $_POST['doctor_id'];

$conn->query("DELETE FROM appointments WHERE id = $id");

header("Location: view_appointments.php?doctor_id=$doctor_id");
exit;
