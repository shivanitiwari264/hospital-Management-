<?php
include 'db.php';
$msg = "";

// Load dropdown data
$deps = $conn->query("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
$docs = $conn->query("SELECT doctor_id, name FROM doctors ORDER BY name");

// Function to get free beds
function getFreeBeds($conn){
    return $conn->query("SELECT bed_id, bed_number, ward FROM beds WHERE is_occupied = 0 ORDER BY ward, bed_number");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name'] ?? '');
    $age       = intval($_POST['age'] ?? 0);
    $gender    = $_POST['gender'] ?? 'Other';
    $phone     = trim($_POST['phone'] ?? '');
    $dept_id   = ($_POST['dept_id'] ?? '') === '' ? null : intval($_POST['dept_id']);
    $doctor_id = ($_POST['doctor_id'] ?? '') === '' ? null : intval($_POST['doctor_id']);
    $bed_id    = ($_POST['bed_id'] ?? '') === '' ? null : intval($_POST['bed_id']);

    if ($name === '') {
        $msg = "Patient name is required.";
    } else {
        if ($bed_id !== null) {
            // START TRANSACTION
            $conn->begin_transaction();
            try {
                // Lock selected bed row
                $chk = $conn->prepare("SELECT is_occupied FROM beds WHERE bed_id = ? FOR UPDATE");
                $chk->bind_param("i", $bed_id);
                $chk->execute();
                $res = $chk->get_result()->fetch_assoc();
                $chk->close();

                if (!$res) {
                    throw new Exception("Selected bed does not exist!");
                } elseif (intval($res['is_occupied']) === 1) {
                    throw new Exception("Selected bed is already occupied! Please choose another bed.");
                }

                // Insert patient
                $stmt = $conn->prepare("
                    INSERT INTO patients(name, age, gender, phone, dept_id, doctor_id, bed_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param(
                    "sissiii",
                    $name, $age, $gender, $phone, $dept_id, $doctor_id, $bed_id
                );
                $stmt->execute();
                $pid = $stmt->insert_id;
                $stmt->close();

                // Mark bed occupied
                $up = $conn->prepare("UPDATE beds SET is_occupied = 1 WHERE bed_id = ?");
                $up->bind_param("i", $bed_id);
                $up->execute();
                $up->close();

                $conn->commit();
                $msg = "Patient admitted successfully! (ID: $pid)";
            } catch (Exception $e) {
                $conn->rollback();
                $msg = "Error: ".$e->getMessage();
            }
        } else {
            // If no bed selected, simple insert without transaction
            $stmt = $conn->prepare("
                INSERT INTO patients(name, age, gender, phone, dept_id, doctor_id, bed_id)
                VALUES (?, ?, ?, ?, ?, ?, NULL)
            ");
            $stmt->bind_param("sissii", $name, $age, $gender, $phone, $dept_id, $doctor_id);
            if ($stmt->execute()) {
                $pid = $stmt->insert_id;
                $msg = "Patient admitted successfully! (ID: $pid)";
            } else {
                $msg = "Insert failed: ".$stmt->error;
            }
            $stmt->close();
        }
    }
}

include 'header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Admit Patient (One-to-One & One-to-Many)</h4>
                <?php if($msg): ?><div class="alert alert-info"><?=htmlspecialchars($msg)?></div><?php endif; ?>
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name*</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Age</label>
                            <input type="number" class="form-control" name="age" min="0" max="120">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender">
                                <option>Male</option>
                                <option>Female</option>
                                <option selected>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="dept_id">
                                <option value="">-- Select --</option>
                                <?php while($d = $deps->fetch_assoc()): ?>
                                    <option value="<?=$d['dept_id']?>"><?=htmlspecialchars($d['dept_name'])?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Primary Doctor (One-to-Many)</label>
                            <select class="form-select" name="doctor_id">
                                <option value="">-- Select --</option>
                                <?php while($dr = $docs->fetch_assoc()): ?>
                                    <option value="<?=$dr['doctor_id']?>"><?=htmlspecialchars($dr['name'])?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Assign Bed (One-to-One)</label>
                            <select class="form-select" name="bed_id">
                                <option value="">-- Select available bed --</option>
                                <?php
                                $freeBeds = getFreeBeds($conn);
                                while($b = $freeBeds->fetch_assoc()):
                                ?>
                                    <option value="<?=$b['bed_id']?>">
                                        <?=htmlspecialchars($b['bed_number']." (".$b['ward'].")")?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="form-text">Only free beds are shown. On admit, bed becomes occupied.</div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary">Admit</button>
                        <a class="btn btn-outline-secondary" href="patients_list.php">View Patients</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
