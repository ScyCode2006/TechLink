<?php
session_start();
include('connect_1.php');

if (!isset($_SESSION['Technician_id'])) {
  header("Location: Technician_login.php");
  exit();
}

$Technician_id = $_SESSION['Technician_id'];

// Create uploads folder if not exists
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
  mkdir($target_dir, 0777, true);
}

// Check if file uploaded
if (isset($_FILES['profile']) && $_FILES['profile']['error'] == 0) {
    $file_name = basename($_FILES['profile']['name']);
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check file type (only images)
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($_FILES['profile']['tmp_name'], $target_file)) {
            // Update database
            $sql = "UPDATE technicians SET profile = '$target_file' WHERE Technician_id = '$Technician_id'";
            if ($conn->query($sql)) {
                header("Location: Tprofile.php?upload=success");
                exit();
            } else {
                echo "Database error: " . $conn->error;
            }
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "Invalid file type. Please upload JPG, JPEG, PNG, or GIF.";
    }
} else {
    echo "No file uploaded.";
}
?>
