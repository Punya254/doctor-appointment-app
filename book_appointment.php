<?php
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
    function loadSlots() {
        const doctorId = document.getElementById('doctor').value;
        const date = document.getElementById('date').value;
        const timeSelect = document.getElementById('time');

        timeSelect.innerHTML = '<option>Loading...</option>';

        if (doctorId && date) {
            fetch(`get_slots.php?doctor_id=${doctorId}&date=${date}`)
            .then(response => response.json())
            .then(slots => {
                timeSelect.innerHTML = '';
                if (slots.length === 0) {
                    let option = document.createElement('option');
                    option.text = 'No slots available';
                    option.disabled = true;
                    option.selected = true;
                    timeSelect.add(option);
                } else {
                    slots.forEach(slot => {
                        let option = document.createElement('option');
                        option.value = slot;
                        option.text = slot;
                        timeSelect.add(option);
                    });
                }
            });
        }
    }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-primary mb-4">Book an Appointment</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success text-center">
                ✅ Appointment booked successfully!
                <a href="index.php" class="btn btn-success btn-sm ms-2">Back to Home</a>
            </div>
        <?php endif; ?>

        <form action="submit_appointment.php" method="POST" class="bg-white p-4 rounded shadow-sm">
            <div class="mb-3">
                <label for="doctor" class="form-label">Select Doctor:</label>
                <select name="doctor_id" id="doctor" class="form-select" onchange="loadSlots()" required>
                    <option value="">-- Select Doctor --</option>
                    <?php
                    $doctors = $conn->query("SELECT id, name FROM doctors");
                    while ($row = $doctors->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Select Date:</label>
                <input type="date" id="date" name="date" class="form-control" onchange="loadSlots()" required min="<?= date('Y-m-d') ?>">
            </div>

            <div class="mb-3">
                <label for="time" class="form-label">Select Time Slot:</label>
                <select name="time" id="time" class="form-select" required>
                    <option>Select a doctor and date first</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Patient Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number:</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Describe Issue:</label>
                <textarea name="issue" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
        </form>
    </div>
</body>
</html>
