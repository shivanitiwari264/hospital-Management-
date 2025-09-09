<?php
include 'db.php';
$msg = "";

// Load departments for dropdown
$deps = $conn->query("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $spec = trim($_POST['specialization'] ?? '');
  $dept = ($_POST['dept_id'] ?? '') === '' ? null : intval($_POST['dept_id']);

  if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO doctors(name, specialization, dept_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $spec, $dept);
    $ok = $stmt->execute();
    $msg = $ok ? "Doctor added." : "Error: ".$stmt->error;
    $stmt->close();
  } else $msg = "Name is required.";
}

include 'header.php';
?>
<div class="row">
  <div class="col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Add Doctor</h4>
        <?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Name*</label>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" class="form-control" name="specialization">
          </div>
          <div class="mb-3">
            <label class="form-label">Department</label>
            <select class="form-select" name="dept_id">
              <option value="">-- Select --</option>
              <?php while($d = $deps->fetch_assoc()): ?>
                <option value="<?=$d['dept_id']?>"><?=htmlspecialchars($d['dept_name'])?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
    <div class="card mt-3">
      <div class="card-body">
        <h5 class="mb-3">Doctors</h5>
        <table class="table table-sm table-striped">
          <thead><tr><th>#</th><th>Name</th><th>Spec</th><th>Dept</th></tr></thead>
          <tbody>
          <?php
            $res = $conn->query("
              SELECT d.doctor_id, d.name, d.specialization, dp.dept_name
              FROM doctors d
              LEFT JOIN departments dp ON dp.dept_id = d.dept_id
              ORDER BY d.doctor_id DESC
            ");
            while($r = $res->fetch_assoc()):
          ?>
            <tr>
              <td><?=$r['doctor_id']?></td>
              <td><?=htmlspecialchars($r['name'])?></td>
              <td><?=htmlspecialchars($r['specialization'])?></td>
              <td><?=htmlspecialchars($r['dept_name'] ?? '-')?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div></body></html>
