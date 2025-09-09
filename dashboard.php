<?php
include 'db.php';
include 'header.php';

// fetch counts safely
$counts = [
  'patients' => 0,
  'doctors' => 0,
  'departments' => 0,
  'free_beds' => 0,
  'icu_occupied' => 0,
  'icu_total' => 0
];

$result = $conn->query("SELECT COUNT(*) AS c FROM patients");
$counts['patients'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM doctors");
$counts['doctors'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM departments");
$counts['departments'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE is_occupied=0");
$counts['free_beds'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE is_occupied=1 AND room_type='ICU'");
$counts['icu_occupied'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE room_type='ICU'");
$counts['icu_total'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

// latest 5 patients
$latest = $conn->query("
SELECT p.patient_id, p.name, p.age, p.gender, p.admitted_on,
       dr.name AS doctor_name, b.bed_number, d.dept_name
FROM patients p
LEFT JOIN doctors dr ON dr.doctor_id = p.doctor_id
LEFT JOIN beds b     ON b.bed_id = p.bed_id
LEFT JOIN departments d ON d.dept_id = p.dept_id
ORDER BY p.patient_id DESC
LIMIT 5
");

// Bed stats for Chart
$bed_stats = $conn->query("SELECT room_type,
                            SUM(is_occupied=1) AS occupied,
                            COUNT(*) AS total
                            FROM beds GROUP BY room_type");
$bed_labels = [];
$bed_occupied = [];
$bed_free = [];
while($row = $bed_stats->fetch_assoc()){
    $bed_labels[] = $row['room_type'];
    $bed_occupied[] = $row['occupied'];
    $bed_free[] = $row['total'] - $row['occupied'];
}
?>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar Quick Stats -->
    <div class="col-lg-2 bg-light vh-100 p-3">
      <h5 class="text-center mb-4">Quick Stats</h5>
      <div class="mb-3 p-3 bg-primary text-white rounded shadow-sm">
        <i class="fa-solid fa-user-injured fa-lg me-2"></i> Total Patients
        <div class="fw-bold"><?= $counts['patients'] ?></div>
      </div>
      <div class="mb-3 p-3 bg-success text-white rounded shadow-sm">
        <i class="fa-solid fa-user-doctor fa-lg me-2"></i> Doctors
        <div class="fw-bold"><?= $counts['doctors'] ?></div>
      </div>
      <div class="mb-3 p-3 bg-warning text-white rounded shadow-sm">
        <i class="fa-solid fa-bed fa-lg me-2"></i> Free Beds
        <div class="fw-bold"><?= $counts['free_beds'] ?></div>
      </div>
      <div class="mb-3 p-3 bg-danger text-white rounded shadow-sm">
        <i class="fa-solid fa-procedures fa-lg me-2"></i> ICU Occupied
        <div class="fw-bold"><?= $counts['icu_occupied'] ?> / <?= $counts['icu_total'] ?></div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-10">

      <!-- Hero Banner -->
      <div class="card text-white shadow-sm mb-4">
        <img src="hospital.jpg" class="card-img" alt="Hospital" style="height:250px;object-fit:cover;">
        <div class="card-img-overlay d-flex flex-column justify-content-center text-center" style="background:rgba(0,0,0,0.4);">
          <h2>Welcome to <span class="text-warning">S.T. Hospital</span></h2>
          <p>Quality Care • Trusted Doctors • 24/7 Emergency</p>
        </div>
      </div>

      <!-- Accordion Panels -->
      <div class="accordion mb-4" id="dashboardAccordion">

        <!-- Latest Admissions -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
              Latest Admissions
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#dashboardAccordion">
            <div class="accordion-body">
              <table class="table table-striped table-hover">
                <thead>
                  <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Doctor</th><th>Bed</th><th>Dept</th><th>Admitted On</th></tr>
                </thead>
                <tbody>
                  <?php if($latest && $latest->num_rows): ?>
                    <?php while($row=$latest->fetch_assoc()): ?>
                      <tr>
                        <td><?= htmlspecialchars($row['patient_id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['age']) ?></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['doctor_name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['bed_number'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['dept_name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['admitted_on']) ?></td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="8" class="text-center">No admissions yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Alerts -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
              Alerts / Notifications
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#dashboardAccordion">
            <div class="accordion-body">
              <?php if($counts['icu_occupied'] >= $counts['icu_total']): ?>
                <div class="alert alert-danger">⚠ ICU beds are full!</div>
              <?php else: ?>
                <div class="alert alert-success">ICU beds available: <?= $counts['icu_total'] - $counts['icu_occupied'] ?></div>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>

      <!-- Chart Section -->
      <div class="card shadow-sm p-3 mb-4">
        <h5>Bed Occupancy by Room Type</h5>
        <canvas id="bedChart"></canvas>
      </div>

    </div>
  </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('bedChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($bed_labels) ?>,
        datasets: [
          {
            label: 'Occupied Beds',
            data: <?= json_encode($bed_occupied) ?>,
            backgroundColor: 'rgba(220,53,69,0.7)'
          },
          {
            label: 'Free Beds',
            data: <?= json_encode($bed_free) ?>,
            backgroundColor: 'rgba(40,167,69,0.7)'
          }
        ]
    },
    options: {
      responsive:true,
      scales: { y: { beginAtZero:true } }
    }
});
</script>
