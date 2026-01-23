<?php
include 'db.php';

echo "Setting up database tables...\n";

// Create departments table
$sql = "CREATE TABLE IF NOT EXISTS departments (
    dept_id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL
)";

if ($conn->query($sql)) {
    echo "✓ Departments table created or already exists\n";
} else {
    echo "✗ Error creating departments table: " . $conn->error . "\n";
}

// Insert some default departments if table is empty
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
    echo "✓ Default departments inserted\n";
}

echo "Database setup complete!\n";
?>
