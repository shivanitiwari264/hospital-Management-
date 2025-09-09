<?php
include 'db.php';
include 'header.php';

// fetch summary counts safely
$counts = [
  'patients' => 0,
  'doctors' => 0,
  'departments' => 0,
  'free_beds' => 0
];

$result = $conn->query("SELECT COUNT(*) AS c FROM patients");
$counts['patients'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM doctors");
$counts['doctors'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM departments");
$counts['departments'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

$result = $conn->query("SELECT COUNT(*) AS c FROM beds WHERE is_occupied = 0");
$counts['free_beds'] = $result ? (int)$result->fetch_assoc()['c'] : 0;

// latest 5 patients (joined)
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
?>

<!-- Hero Banner -->
<div class="hero mb-4">
  <div class="card text-white shadow-sm">
    <img src="hospital.jpg" 
         class="card-img" 
         alt="Hospital" 
         style="height:350px;object-fit:cover;"
         onerror="this.onerror=null; this.src='hospital.jpg';">
    <div class="card-img-overlay d-flex flex-column justify-content-center text-center" style="background:rgba(0,0,0,0.5);">
      <h1 class="display-5 fw-bold">Welcome to <span class="text-warning">S.T. Hospital</span></h1>
      <p class="lead">Quality Care • Trusted Doctors • 24/7 Emergency</p>
      <div class="mt-3">
        <a href="patients_add.php" class="btn btn-primary btn-lg me-2"><i class="fa-solid fa-bed-pulse me-2"></i> Admit Patient</a>
        <a href="doctors_add.php" class="btn btn-outline-light btn-lg"><i class="fa-solid fa-user-doctor me-2"></i> Add Doctor</a>
      </div>
    </div>
  </div>
</div>


<!-- Stats -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-lg-3">
    <div class="p-3 stat-card card border-0 shadow-sm">
      <div class="d-flex align-items-center">
        <div class="me-3 display-6 text-primary"><i class="fa-solid fa-user-injured"></i></div>
        <div>
          <div class="small-muted">Total Patients</div>
          <div class="h4 mb-0"><?= htmlspecialchars($counts['patients']) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="p-3 stat-card card border-0 shadow-sm">
      <div class="d-flex align-items-center">
        <div class="me-3 display-6 text-success"><i class="fa-solid fa-user-doctor"></i></div>
        <div>
          <div class="small-muted">Doctors</div>
          <div class="h4 mb-0"><?= htmlspecialchars($counts['doctors']) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="p-3 stat-card card border-0 shadow-sm">
      <div class="d-flex align-items-center">
        <div class="me-3 display-6 text-info"><i class="fa-solid fa-sitemap"></i></div>
        <div>
          <div class="small-muted">Departments</div>
          <div class="h4 mb-0"><?= htmlspecialchars($counts['departments']) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="p-3 stat-card card border-0 shadow-sm">
      <div class="d-flex align-items-center">
        <div class="me-3 display-6 text-warning"><i class="fa-solid fa-bed"></i></div>
        <div>
          <div class="small-muted">Free Beds</div>
          <div class="h4 mb-0"><?= htmlspecialchars($counts['free_beds']) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Latest admissions -->
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Latest Admissions</h5>
          <a href="patients_list.php" class="btn btn-sm btn-outline-secondary">View all</a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Doctor</th><th>Bed</th><th>Department</th><th>Admitted On</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($latest && $latest->num_rows): ?>
                <?php while($row = $latest->fetch_assoc()): ?>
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
                <tr><td colspan="8" class="text-center small-muted">No admissions yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Footer with contact + ambulance info -->
<footer class="page-footer bg-dark text-light mt-5 pt-4 pb-3">
  <div class="container">
    <div class="row g-4">

      <!-- Contact form -->
      <div class="col-md-4">
  <h5 class="mb-3">📩 Contact Us</h5>
  <form method="post" action="contact_save.php" class="needs-validation" novalidate>
    <div class="mb-2">
      <input type="text" name="name" class="form-control" placeholder="Your Name" required>
    </div>
    <div class="mb-2">
      <input type="email" name="email" class="form-control" placeholder="Your Email" required>
    </div>
    <div class="mb-2">
      <textarea name="message" class="form-control" rows="3" placeholder="Message..." required></textarea>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Send</button>
  </form>

  <!-- View Messages Button -->
  <div class="mt-3">
    <a href="messages_list.php" class="btn btn-outline-light btn-sm w-100">
      📜 View Messages
    </a>
  </div>
</div>

      <!-- Address -->
      <div class="col-md-4">
        <h5 class="mb-3">🏥 Our Location</h5>
        <p class="small mb-1">S.T. Hospital, Boisar</p>
        <p class="small mb-1">Palghar District, Maharashtra, India</p>
        <p class="small mb-1">📧 info@sthospital.com</p>
        <p class="small">📞 +91 98765-43210</p>
        <iframe  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.513442345!2d72.75520271539168!3d19.803456686696557!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be72b3ac2fd4f23%3A0xa5d64bb9ecb7a20!2sBoisar%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1693415000000!5m2!1sen!2sin" 
  width="100%" 
  height="150" 
  style="border:0;" 
  allowfullscreen 
  loading="lazy">
</iframe>
              </div>
      <!-- Ambulance / emergency info -->
      <div class="col-md-4">
        <h5 class="mb-3">🚑 Emergency Ambulance</h5>
        <p class="small">Available 24/7 for emergencies. Call us immediately if you need urgent medical help.</p>
        <div class="d-flex align-items-center bg-light text-dark p-3 rounded shadow-sm">
          <i class="fa-solid fa-truck-medical fa-2x text-danger me-3"></i>
          <div>
            <div class="fw-bold">Helpline:</div>
            <div class="fs-5 text-danger">+91 108 / +91 12345-67890</div>
          </div>
        </div>
      </div>

    </div>

    <hr class="border-secondary mt-4">

    <div class="text-center small">
      &copy; <?= date('Y') ?> S.T. Hospital — Demo project. Built with PHP & MySQL.
    </div>
  </div>
</footer>

</div> <!-- /container -->

<!-- Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
