<?php
include 'db.php';
$msg = "";

// Handle Add Bed form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_bed'])) {
  $bed_number = trim($_POST['bed_number'] ?? '');
  $ward = trim($_POST['ward'] ?? '');
  $is_occupied = isset($_POST['is_occupied']) ? 1 : 0;

  if ($bed_number && $ward) {
    $stmt = $conn->prepare("INSERT INTO beds(bed_number, ward, is_occupied) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $bed_number, $ward, $is_occupied);
    $ok = $stmt->execute();
    $msg = $ok ? "✅ Bed added successfully." : "❌ Error: ".$stmt->error;
    $stmt->close();
  } else {
    $msg = "⚠️ Please enter all fields.";
  }
}

// Handle Toggle Status (Available <-> Occupied)
if (isset($_GET['toggle_id'])) {
  $bed_id = intval($_GET['toggle_id']);
  $conn->query("UPDATE beds SET is_occupied = 1 - is_occupied WHERE bed_id=$bed_id");
  header("Location: beds.php"); // refresh page after update
  exit;
}

include 'header.php';
?>

<div class="row">
  <div class="col-lg-8">

    <!-- Add Bed Form -->
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h4 class="mb-3">➕ Add Bed</h4>
        <?php if($msg): ?>
          <div class="alert alert-info"><?=htmlspecialchars($msg)?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="add_bed" value="1">
          <div class="mb-3">
            <label class="form-label">Bed Number</label>
            <input type="text" name="bed_number" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Ward</label>
            <input type="text" name="ward" class="form-control" required>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" name="is_occupied" class="form-check-input" id="occupiedCheck">
            <label class="form-check-label" for="occupiedCheck">Occupied?</label>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>

    <!-- Beds List -->
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h5 class="mb-3">🛏️ All Beds</h5>
        <table class="table table-sm table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Number</th>
              <th>Ward</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
            $res = $conn->query("SELECT bed_id, bed_number, ward, is_occupied FROM beds ORDER BY bed_id DESC");
            while($r = $res->fetch_assoc()):
          ?>
            <tr>
              <td><?=$r['bed_id']?></td>
              <td><?=htmlspecialchars($r['bed_number'])?></td>
              <td><?=htmlspecialchars($r['ward'])?></td>
              <td>
                <?php if ($r['is_occupied']): ?>
                  <span class="badge bg-danger">Occupied</span>
                <?php else: ?>
                  <span class="badge bg-success">Available</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="?toggle_id=<?=$r['bed_id']?>" class="btn btn-sm btn-warning">
                  <?= $r['is_occupied'] ? "Mark Available" : "Mark Occupied" ?>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

</div>
</body>
</html>
