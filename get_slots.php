<?php
require 'db.php';

if (isset($_GET['doctor_id']) && isset($_GET['date'])) {
    $doctor_id = $_GET['doctor_id'];
    $date = $_GET['date'];

    // Get the day of the week from the selected date
    $day = date('l', strtotime($date));

    // Fetch schedule for that doctor on that day
    $stmt = $conn->prepare("SELECT start_time, end_time FROM doctor_schedule WHERE doctor_id = ? AND day = ?");
    $stmt->bind_param("is", $doctor_id, $day);
    $stmt->execute();
    $result = $stmt->get_result();

    $slots = [];

    if ($row = $result->fetch_assoc()) {
        $start = strtotime($row['start_time']);
        $end = strtotime($row['end_time']);

        while ($start < $end) {
            $slot = date('H:i', $start);

            // Check if this slot is already booked
            $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id = ? AND date = ? AND time = ?");
            $check->bind_param("iss", $doctor_id, $date, $slot);
            $check->execute();
            $check_result = $check->get_result();

            if ($check_result->num_rows == 0) {
                $slots[] = $slot;
            }

            $start = strtotime('+15 minutes', $start);
        }
    }

    echo json_encode($slots);
}
?>
