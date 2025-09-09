<?php
include 'db.php';

if (isset($_GET['patient_id'])) {
    $patient_id = intval($_GET['patient_id']);

    // Get patient info
    $sql = "SELECT p.patient_id, p.doctor_id, p.bed_id, p.admitted_on,
                   d.name AS doctor_name, b.bed_number
            FROM patients p
            LEFT JOIN doctors d ON d.doctor_id = p.doctor_id
            LEFT JOIN beds b ON b.bed_id = p.bed_id
            WHERE p.patient_id = $patient_id";
    $res = $conn->query($sql);
    $patient = $res->fetch_assoc();

    if ($patient) {
        // Example charges (later dynamic bana sakte ho)
        $room_charges = 1000;
        $doctor_fees = 800;
        $medicine_charges = 500;
        $total = $room_charges + $doctor_fees + $medicine_charges;

        // Update discharge date in patients table
        $conn->query("UPDATE patients SET discharge_date = NOW() WHERE patient_id = $patient_id");

        // Insert into discharge_bills table
        $stmt = $conn->prepare("INSERT INTO discharge_bills 
            (patient_id, doctor_id, bed_id, room_charges, doctor_fees, medicine_charges, total_amount) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidddd", $patient_id, $patient['doctor_id'], $patient['bed_id'],
                          $room_charges, $doctor_fees, $medicine_charges, $total);
        $stmt->execute();

        // Free up the bed
        $conn->query("UPDATE beds SET is_occupied = 0 WHERE bed_id = {$patient['bed_id']}");

        echo "<script>alert('Patient discharged and bill saved successfully!'); window.location='patients_list.php';</script>";
    } else {
        echo "Invalid patient ID.";
    }
}
?>
