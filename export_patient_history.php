<?php
include 'db.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=patient_history.xls");

// Use same filters as patient_history.php
$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : '';
$ward = isset($_GET['ward']) ? $_GET['ward'] : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$sql = "
SELECT p.patient_id, p.name, p.age, p.gender, p.phone,
       p.admitted_on, p.discharge_date,
       d.dept_name,
       dr.name AS doctor_name,
       b.bed_number, b.ward,
       bl.total_amount AS bill_amount
FROM patients p
LEFT JOIN departments d ON d.dept_id = p.dept_id
LEFT JOIN doctors dr ON dr.doctor_id = p.doctor_id
LEFT JOIN beds b ON b.bed_id = p.bed_id
LEFT JOIN bills bl ON bl.patient_id = p.patient_id
WHERE 1=1
";

if($doctor_id) $sql .= " AND p.doctor_id=$doctor_id";
if($ward) $sql .= " AND b.ward='$ward'";
if($from_date) $sql .= " AND p.admitted_on >= '$from_date'";
if($to_date) $sql .= " AND p.admitted_on <= '$to_date'";

$sql .= " ORDER BY p.admitted_on DESC";

$result = $conn->query($sql);

echo "<table border='1'>";
echo "<tr>
<th>Patient ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th>
<th>Department</th><th>Doctor</th><th>Bed</th><th>Ward</th>
<th>Admitted On</th><th>Discharged On</th><th>Bill</th>
</tr>";

while($row=$result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['patient_id']}</td>
    <td>".htmlspecialchars($row['name'])."</td>
    <td>{$row['age']}</td>
    <td>{$row['gender']}</td>
    <td>".htmlspecialchars($row['phone'])."</td>
    <td>".htmlspecialchars($row['dept_name'] ?? '-')."</td>
    <td>".htmlspecialchars($row['doctor_name'] ?? '-')."</td>
    <td>{$row['bed_number']}</td>
    <td>{$row['ward']}</td>
    <td>{$row['admitted_on']}</td>
    <td>{$row['discharge_date']}</td>
    <td>{$row['bill_amount']}</td>
    </tr>";
}

echo "</table>";
