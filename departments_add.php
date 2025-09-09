<?php
include 'db.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['dept_name'] ?? '');
  if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO departments(dept_name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $ok = $stmt->execute();
    $msg = $ok ? "Department added." : "Error: ".$stmt->error;
    $stmt->close();
  } else $msg = "Enter department name.";
}
include 'header.php';
?>
<div class="row">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Add Department</h4>
        <?php if($msg): ?><div class="alert alert-info"><?=htmlspecialchars($msg)?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="dept_name" class="form-control" required>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
    <div class="card mt-3">
      <div class="card-body">
        <h5 class="mb-3">Departments</h5>
        <table class="table table-sm table-striped">
          <thead><tr><th>#</th><th>Name</th></tr></thead>
          <tbody>
          <?php
            $res = $conn->query("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
            while($r = $res->fetch_assoc()):
          ?>
            <tr><td><?=$r['dept_id']?></td><td><?=htmlspecialchars($r['dept_name'])?></td></tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div></body></html>
