<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['patient_id'])) {
    die("<div class='alert alert-danger'>Patient ID missing.</div>");
}

$patient_id = intval($_GET['patient_id']);

// Fetch patient info with doctor & bed
$sql = "SELECT p.patient_id, p.name, p.admitted_on, p.bed_id, p.doctor_id,
               b.bed_number, b.ward,
               d.name AS doctor_name
        FROM patients p
        LEFT JOIN beds b ON b.bed_id = p.bed_id
        LEFT JOIN doctors d ON d.doctor_id = p.doctor_id
        WHERE p.patient_id = $patient_id";
$res = $conn->query($sql);
$patient = $res->fetch_assoc();

if (!$patient) {
    echo "<div class='alert alert-danger'>Invalid patient ID.</div>";
    exit;
}

// Update discharge_date
$conn->query("UPDATE patients SET discharge_date = NOW() WHERE patient_id = $patient_id");

// Example charges (replace with dynamic calculation if needed)
$room_charges = 500.00;  
$doctor_fees = 1000.00;  
$medicine_charges = 300.00;  
$total = $room_charges + $doctor_fees + $medicine_charges;

// Insert into bills table
$stmt = $conn->prepare("INSERT INTO bills 
    (patient_id, doctor_id, room_charges, doctor_fees, medicine_charges, total_amount) 
    VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iiddid", 
    $patient_id, 
    $patient['doctor_id'], 
    $room_charges, 
    $doctor_fees, 
    $medicine_charges, 
    $total
);
$stmt->execute();

// Capture Bill ID
$bill_id = $stmt->insert_id;

// Free the bed
if ($patient['bed_id']) {
    $updateBed = $conn->prepare("UPDATE beds SET is_occupied=0 WHERE bed_id=?");
    $updateBed->bind_param("i", $patient['bed_id']);
    $updateBed->execute();
}

// Fetch available beds
$beds = $conn->query("SELECT bed_number, ward FROM beds WHERE is_occupied = 0 ORDER BY ward, bed_number");
?>

<div class="container mt-4">
    <div class="alert alert-success">
        <h4>✅ Patient discharged, bill generated! (Bill ID: <?=$bill_id?>)</h4>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h5>Available Beds Now</h5></div>
        <div class="card-body p-0">
            <?php if ($beds->num_rows > 0): ?>
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Bed No</th>
                        <th>Ward</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $beds->fetch_assoc()): ?>
                    <tr>
                        <td><?=htmlspecialchars($row['bed_number'])?></td>
                        <td><?=htmlspecialchars($row['ward'])?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="p-3 mb-0">No beds available right now.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Buttons -->
    <a href="patients_list.php" class="btn btn-primary mb-2">⬅ Back to Patients List</a>
    <a href="print_bill.php?bill_id=<?=$bill_id?>" target="_blank" class="btn btn-success mb-3">
        🖨️ Print / View Bill
    </a>
</div>
