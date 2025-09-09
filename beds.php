<?php
include 'db.php';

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
  <div class="col-lg-10">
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
        <a href="bed_add.php" class="btn btn-primary mt-3">➕ Add New Bed</a>
      </div>
    </div>
  </div>
</div>

</div>
</body>
</html>
