<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
include 'db.php';

$doctor_id = $_GET['id'];

// Delete all related data
$conn->query("DELETE FROM appointments WHERE doctor_id = $doctor_id");
$conn->query("DELETE FROM doctor_schedule WHERE doctor_id = $doctor_id");
$conn->query("DELETE FROM doctors WHERE id = $doctor_id");

header("Location: admin_panel.php");
exit;
