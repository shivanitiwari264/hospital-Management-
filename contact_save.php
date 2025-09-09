<?php
include 'db.php';

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        // prepare insert query (use your table name)
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            // redirect with success message
            header("Location: index.php?msg=success");
            exit;
        } else {
            echo "❌ Error saving message: " . $conn->error;
        }
    } else {
        echo "⚠️ Please fill all fields.";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
