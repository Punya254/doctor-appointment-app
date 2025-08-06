<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $issue = $_POST['issue'];

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_name, date, time, phone, issue) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $doctor_id, $name, $date, $time, $phone, $issue);
    
    if ($stmt->execute()) {
        header("Location: book_appointment.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
