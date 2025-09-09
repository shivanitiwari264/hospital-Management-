<?php
include 'db.php';
include 'header.php';

// Fetch all bills from 'bills' table
$result = $conn->query("
    SELECT b.id AS bill_id,
           b.room_charges, b.doctor_fees, b.medicine_charges, b.total_amount, p.discharge_date,
           p.name AS patient_name, d.name AS doctor_name, bed.bed_number, bed.ward
    FROM bills b
    LEFT JOIN patients p ON b.patient_id = p.patient_id
    LEFT JOIN doctors d ON b.doctor_id = d.doctor_id
    LEFT JOIN beds bed ON p.bed_id = bed.bed_id
    ORDER BY b.id DESC
");
?>
<div class="container mt-3">
  <h2 class="mb-3"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Discharge Bills</h2>
  <div class="card shadow-sm">
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Bill ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Bed</th>
            <th>Ward</th>
            <th>Room Charges</th>
            <th>Doctor Fees</th>
            <th>Medicine Charges</th>
            <th>Total</th>
            <th>Discharge Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?=$row['bill_id']?></td>
            <td><?=htmlspecialchars($row['patient_name'])?></td>
            <td><?=htmlspecialchars($row['doctor_name'])?></td>
            <td><?=htmlspecialchars($row['bed_number'])?></td>
            <td><?=htmlspecialchars($row['ward'])?></td>
            <td>₹<?=number_format($row['room_charges'],2)?></td>
            <td>₹<?=number_format($row['doctor_fees'],2)?></td>
            <td>₹<?=number_format($row['medicine_charges'],2)?></td>
            <td><b>₹<?=number_format($row['total_amount'],2)?></b></td>
            <td><?=$row['discharge_date']?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
