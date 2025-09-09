<?php
include 'db.php';

// Step 1: patient_id check
if (!isset($_GET['patient_id'])) {
    die("Patient ID not provided.");
}
$patient_id = intval($_GET['patient_id']);

// Step 2: agar form submit hua ho to update kare
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name      = $_POST['name'];
    $age       = $_POST['age'];
    $gender    = $_POST['gender'];
    $phone     = $_POST['phone'];
    $dept_id   = $_POST['dept_id'];
    $doctor_id = $_POST['doctor_id'];
    $bed_id    = $_POST['bed_id'];

    $sql = "UPDATE patients 
            SET name=?, age=?, gender=?, phone=?, dept_id=?, doctor_id=?, bed_id=?
            WHERE patient_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sissiiii", $name, $age, $gender, $phone, $dept_id, $doctor_id, $bed_id, $patient_id);

    if ($stmt->execute()) {
        header("Location: patients_list.php"); // 👈 apna list page ka naam daalna
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Step 3: patient details fetch kare
$sql = "SELECT * FROM patients WHERE patient_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

// Step 4: departments, doctors, beds fetch for dropdown
$departments = $conn->query("SELECT dept_id, dept_name FROM departments");
$doctors     = $conn->query("SELECT doctor_id, name FROM doctors");

// Free beds + current patient ka apna bed
$beds = $conn->query("
    SELECT b.bed_id, b.bed_number 
    FROM beds b 
    LEFT JOIN patients p ON p.bed_id = b.bed_id AND p.patient_id != $patient_id
    WHERE p.bed_id IS NULL OR b.bed_id = {$patient['bed_id']}
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Patient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4>Edit Patient - ID <?= $patient_id ?></h4>
    </div>
    <div class="card-body">
      <form method="post">
        
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($patient['name']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Age</label>
          <input type="number" name="age" value="<?= $patient['age'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-control" required>
            <option value="Male"   <?= $patient['gender']=='Male'?'selected':'' ?>>Male</option>
            <option value="Female" <?= $patient['gender']=='Female'?'selected':'' ?>>Female</option>
            <option value="Other"  <?= $patient['gender']=='Other'?'selected':'' ?>>Other</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Department</label>
          <select name="dept_id" class="form-control" required>
            <?php while($d = $departments->fetch_assoc()): ?>
              <option value="<?= $d['dept_id'] ?>" <?= $d['dept_id']==$patient['dept_id']?'selected':'' ?>>
                <?= htmlspecialchars($d['dept_name']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Doctor</label>
          <select name="doctor_id" class="form-control" required>
            <?php while($dr = $doctors->fetch_assoc()): ?>
              <option value="<?= $dr['doctor_id'] ?>" <?= $dr['doctor_id']==$patient['doctor_id']?'selected':'' ?>>
                <?= htmlspecialchars($dr['name']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Bed</label>
          <select name="bed_id" class="form-control" required>
            <?php while($b = $beds->fetch_assoc()): ?>
              <option value="<?= $b['bed_id'] ?>" <?= $b['bed_id']==$patient['bed_id']?'selected':'' ?>>
                Bed <?= htmlspecialchars($b['bed_number']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="patients_list.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
