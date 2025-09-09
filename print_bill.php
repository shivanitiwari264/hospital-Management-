<?php
include 'db.php';

if(!isset($_GET['bill_id'])) {
    die("<div class='alert alert-danger'>Bill ID missing</div>");
}

$bill_id = intval($_GET['bill_id']);

// Fetch single bill with patient, doctor, bed info
$sql = "SELECT b.id AS bill_id, b.room_charges, b.doctor_fees, b.medicine_charges,
               b.total_amount, p.discharge_date,
               p.name AS patient_name,
               d.name AS doctor_name,
               bed.bed_number, bed.ward
        FROM bills b
        LEFT JOIN patients p ON b.patient_id = p.patient_id
        LEFT JOIN doctors d ON b.doctor_id = d.doctor_id
        LEFT JOIN beds bed ON p.bed_id = bed.bed_id
        WHERE b.id = $bill_id
        LIMIT 1";

$result = $conn->query($sql);

if(!$result || $result->num_rows == 0) {
    die("<div class='alert alert-danger'>Bill not found</div>");
}

$bill = $result->fetch_assoc();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Discharge Bill #<?=$bill['bill_id']?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { margin: 20px; }
@media print {
  .no-print { display: none; }
}
</style>
</head>
<body>
<div class="container">
  <h2 class="mb-3">Discharge Bill #<?=$bill['bill_id']?></h2>
  <hr>
  <p><b>Patient:</b> <?=htmlspecialchars($bill['patient_name'])?></p>
  <p><b>Doctor:</b> <?=htmlspecialchars($bill['doctor_name'])?></p>
  <p><b>Bed Number:</b> <?=htmlspecialchars($bill['bed_number'])?></p>
  <p><b>Ward:</b> <?=htmlspecialchars($bill['ward'])?></p>
  <p><b>Discharge Date:</b> <?=$bill['discharge_date']?></p>

  <table class="table table-bordered mt-3">
    <thead class="table-dark">
      <tr>
        <th>Room Charges</th>
        <th>Doctor Fees</th>
        <th>Medicine Charges</th>
        <th>Total Amount</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>₹<?=number_format($bill['room_charges'],2)?></td>
        <td>₹<?=number_format($bill['doctor_fees'],2)?></td>
        <td>₹<?=number_format($bill['medicine_charges'],2)?></td>
        <td>₹<?=number_format($bill['total_amount'],2)?></td>
      </tr>
    </tbody>
  </table>

  <button class="btn btn-success no-print" onclick="window.print()">🖨️ Print Bill</button>
  <a href="patients_list.php" class="btn btn-secondary no-print">⬅ Back to Patients List</a>
</div>
</body>
</html>
