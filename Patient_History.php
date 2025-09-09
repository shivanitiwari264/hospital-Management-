<?php
include 'db.php';
include 'header.php';

// Filters
$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : '';
$ward = isset($_GET['ward']) ? $_GET['ward'] : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

// Base query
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

// Apply filters
if($doctor_id) $sql .= " AND p.doctor_id=$doctor_id";
if($ward) $sql .= " AND b.ward='$ward'";
if($from_date) $sql .= " AND p.admitted_on >= '$from_date'";
if($to_date) $sql .= " AND p.admitted_on <= '$to_date'";

$sql .= " ORDER BY p.admitted_on DESC";

$result = $conn->query($sql);

// Fetch doctors and wards for filter dropdowns
$doctors = $conn->query("SELECT doctor_id, name FROM doctors ORDER BY name");
$wards = $conn->query("SELECT DISTINCT ward FROM beds ORDER BY ward");
?>
<div class="container mt-4">
    <h2>Patient History</h2>

    <!-- Filters -->
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-3">
            <label>Doctor</label>
            <select name="doctor_id" class="form-select">
                <option value="">All</option>
                <?php while($d=$doctors->fetch_assoc()): ?>
                    <option value="<?=$d['doctor_id']?>" <?=($doctor_id==$d['doctor_id'])?'selected':''?>><?=htmlspecialchars($d['name'])?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Ward</label>
            <select name="ward" class="form-select">
                <option value="">All</option>
                <?php while($w=$wards->fetch_assoc()): ?>
                    <option value="<?=$w['ward']?>" <?=($ward==$w['ward'])?'selected':''?>><?=$w['ward']?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label>From Date</label>
            <input type="date" name="from_date" value="<?=$from_date?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label>To Date</label>
            <input type="date" name="to_date" value="<?=$to_date?>" class="form-control">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="export_patient_history.php?<?=http_build_query($_GET)?>" class="btn btn-success">Export Excel</a>
        </div>
    </form>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Patient ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Doctor</th>
                        <th>Bed</th>
                        <th>Ward</th>
                        <th>Admitted On</th>
                        <th>Discharged On</th>
                        <th>Bill</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row=$result->fetch_assoc()): ?>
                        <tr>
                            <td><?=$row['patient_id']?></td>
                            <td><?=htmlspecialchars($row['name'])?></td>
                            <td><?=$row['age']?></td>
                            <td><?=$row['gender']?></td>
                            <td><?=htmlspecialchars($row['phone'])?></td>
                            <td><?=htmlspecialchars($row['dept_name'] ?? '-')?></td>
                            <td><?=htmlspecialchars($row['doctor_name'] ?? '-')?></td>
                            <td><?=$row['bed_number'] ?? '-'?></td>
                            <td><?=$row['ward'] ?? '-'?></td>
                            <td><?=$row['admitted_on']?></td>
                            <td><?=$row['discharge_date'] ?? '-'?></td>
                            <td><?=isset($row['bill_amount']) ? '₹'.number_format($row['bill_amount'],2) : '-'?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
