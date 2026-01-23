<?php
include 'db.php';

echo "<h2>Database Setup</h2>";

// Create departments table
$sql = "CREATE TABLE IF NOT EXISTS departments (
    dept_id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✓ Departments table created or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating departments table: " . $conn->error . "</p>";
}

// Create doctors table (if it doesn't exist)
$sql = "CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    dept_id INT,
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id)
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✓ Doctors table created or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating doctors table: " . $conn->error . "</p>";
}

// Create beds table (if it doesn't exist)
$sql = "CREATE TABLE IF NOT EXISTS beds (
    bed_id INT AUTO_INCREMENT PRIMARY KEY,
    bed_number VARCHAR(20) NOT NULL,
    ward VARCHAR(50) NOT NULL,
    room_type VARCHAR(20) DEFAULT 'General',
    is_occupied BOOLEAN DEFAULT 0
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✓ Beds table created or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating beds table: " . $conn->error . "</p>";
}

// Create patients table (if it doesn't exist)
$sql = "CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT,
    gender VARCHAR(10),
    admitted_on DATE,
    doctor_id INT,
    dept_id INT,
    bed_id INT,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id),
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id),
    FOREIGN KEY (bed_id) REFERENCES beds(bed_id)
)";

if ($conn->query($sql)) {
    echo "<p style='color: green;'>✓ Patients table created or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating patients table: " . $conn->error . "</p>";
}

// Insert default departments if table is empty
$check = $conn->query("SELECT COUNT(*) as count FROM departments");
if ($check && $check->fetch_assoc()['count'] == 0) {
    $default_depts = [
        'General Medicine',
        'Cardiology', 
        'Neurology',
        'Orthopedics',
        'Pediatrics',
        'Emergency',
        'Surgery',
        'Radiology'
    ];
    
    $stmt = $conn->prepare("INSERT INTO departments (dept_name) VALUES (?)");
    foreach ($default_depts as $dept) {
        $stmt->bind_param("s", $dept);
        $stmt->execute();
    }
    $stmt->close();
    echo "<p style='color: green;'>✓ Default departments inserted</p>";
}

// Insert some sample beds if empty
$check = $conn->query("SELECT COUNT(*) as count FROM beds");
if ($check && $check->fetch_assoc()['count'] == 0) {
    $wards = ['Ground Floor', 'First Floor', 'Second Floor'];
    $stmt = $conn->prepare("INSERT INTO beds (bed_number, ward, room_type) VALUES (?, ?, ?)");
    
    for ($w = 0; $w < count($wards); $w++) {
        for ($i = 1; $i <= 10; $i++) {
            $bed_number = "B" . ($w + 1) . sprintf("%02d", $i);
            $room_type = ($i <= 2) ? 'ICU' : 'General';
            $stmt->bind_param("sss", $bed_number, $wards[$w], $room_type);
            $stmt->execute();
        }
    }
    $stmt->close();
    echo "<p style='color: green;'>✓ Sample beds inserted</p>";
}

echo "<h3>Setup Complete!</h3>";
echo "<p><a href='index.php'>Go to Hospital Management System</a></p>";
?>
