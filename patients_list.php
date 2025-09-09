<?php
include 'db.php';
include 'header.php';

// Fetch patients with department, doctor, and bed info
$sql = "
SELECT p.patient_id, p.name, p.age, p.gender, p.phone, p.admitted_on, p.discharge_date,
       d.dept_name,
       dr.name AS doctor_name,
       b.bed_number, b.ward
FROM patients p
LEFT JOIN departments d ON d.dept_id = p.dept_id
LEFT JOIN doctors dr ON dr.doctor_id = p.doctor_id
LEFT JOIN beds b ON b.bed_id = p.bed_id
ORDER BY p.patient_id DESC
";
$res = $conn->query($sql);
?>
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Patients List (Joined)</h4>
        <table class="table table-striped table-hover table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Age</th>
              <th>Gender</th>
              <th>Phone</th>
              <th>Department</th>
              <th>Doctor</th>
              <th>Bed</th>
              <th>Ward</th>
              <th>Admitted</th>
              <th>Status</th>
              <th>Actions</th> <!-- 👈 New Column -->
            </tr>
          </thead>
          <tbody>
            <?php while($r = $res->fetch_assoc()): ?>
              <tr>
                <td><?=$r['patient_id']?></td>
                <td><?=htmlspecialchars($r['name'])?></td>
                <td><?=$r['age']?></td>
                <td><?=$r['gender']?></td>
                <td><?=htmlspecialchars($r['phone'])?></td>
                <td><?=htmlspecialchars($r['dept_name'] ?? '-')?></td>
                <td><?=htmlspecialchars($r['doctor_name'] ?? '-')?></td>
                <td><?=htmlspecialchars($r['bed_number'] ?? '-')?></td>
                <td><?=htmlspecialchars($r['ward'] ?? '-')?></td>
                <td><?=$r['admitted_on']?></td>
                <td>
                  <?php if (is_null($r['discharge_date'])) { ?>
                      <a href="discharge.php?patient_id=<?=$r['patient_id']?>" 
                         class="btn btn-danger btn-sm">Discharge</a>
                  <?php } else { ?>
                      <span class="badge bg-success">Discharged</span>
                  <?php } ?>
                </td>
                <td>
                  <a href="edit_patient.php?patient_id=<?=$r['patient_id']?>" 
                     class="btn btn-primary btn-sm">Edit</a> <!-- 👈 Edit Button -->
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div></body></html>
