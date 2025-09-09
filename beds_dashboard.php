<?php
include 'db.php';
include 'header.php';

// Bed counts
$total = $conn->query("SELECT COUNT(*) AS c FROM beds")->fetch_assoc()['c'];
$occupied = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE is_occupied=1")->fetch_assoc()['c'];
$free = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE is_occupied=0")->fetch_assoc()['c'];

// Bed list
$beds = $conn->query("SELECT bed_number, ward, room_type, is_occupied FROM beds ORDER BY ward, bed_number");
?>

<div class="container mt-4">
  <h2>Beds & Rooms Dashboard</h2>

  <div class="row mb-3">
    <div class="col-md-4"><div class="alert alert-info">Total Beds: <?=$total?></div></div>
    <div class="col-md-4"><div class="alert alert-danger">Occupied Beds: <?=$occupied?></div></div>
    <div class="col-md-4"><div class="alert alert-success">Free Beds: <?=$free?></div></div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th>Bed No</th>
            <th>Ward</th>
            <th>Room Type</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while($b = $beds->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($b['bed_number'])?></td>
            <td><?=htmlspecialchars($b['ward'])?></td>
            <td><?=htmlspecialchars($b['room_type'])?></td>
            <td><?= $b['is_occupied'] ? '<span class="text-danger">Occupied</span>' : '<span class="text-success">Available</span>' ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
