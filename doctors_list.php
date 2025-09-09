<?php
include 'db.php';
include 'header.php';

$sql = "
SELECT dr.doctor_id, dr.name, dr.specialization, dp.dept_name,
       COUNT(p.patient_id) AS patient_count
FROM doctors dr
LEFT JOIN departments dp ON dp.dept_id = dr.dept_id
LEFT JOIN patients p ON p.doctor_id = dr.doctor_id
GROUP BY dr.doctor_id, dr.name, dr.specialization, dp.dept_name
ORDER BY patient_count DESC, dr.name
";
$res = $conn->query($sql);
?>
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Doctors & Patient Count (One-to-Many)</h4>
        <table class="table table-striped table-hover table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th><th>Name</th><th>Specialization</th><th>Department</th><th>Patients</th>
            </tr>
          </thead>
          <tbody>
            <?php while($r = $res->fetch_assoc()): ?>
              <tr>
                <td><?=$r['doctor_id']?></td>
                <td><?=htmlspecialchars($r['name'])?></td>
                <td><?=htmlspecialchars($r['specialization'])?></td>
                <td><?=htmlspecialchars($r['dept_name'] ?? '-')?></td>
                <td><?=$r['patient_count']?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div></body></html>
