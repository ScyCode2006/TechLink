<?php
include('connect_1.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $job_id = $_POST['job_id'];
  $status = $_POST['status'];

  $sql = "UPDATE technician SET Status = '$status' WHERE Order_id = '$job_id'";
  if ($conn->query($sql) === TRUE) {
    header("Location: technicians.php?updated=1");
    exit();
  } else {
    echo "Error updating status: " . $conn->error;
  }
}
?>
