<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT b.*, p.name AS patient_name, d.name AS doctor_name 
                               FROM bills b
                               JOIN patients p ON b.patient_id = p.patient_id
                               JOIN doctors d ON b.doctor_id = d.doctor_id
                               ORDER BY b.generated_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Billing List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Billing Records</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Bill ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Room Charges</th>
                <th>Doctor Fees</th>
                <th>Medicine Charges</th>
                <th>Total</th>
                <th>Generated At</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['patient_name']; ?></td>
                <td><?php echo $row['doctor_name']; ?></td>
                <td><?php echo $row['room_charges']; ?></td>
                <td><?php echo $row['doctor_fees']; ?></td>
                <td><?php echo $row['medicine_charges']; ?></td>
                <td><b><?php echo $row['total_amount']; ?></b></td>
                <td><?php echo $row['generated_at']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
