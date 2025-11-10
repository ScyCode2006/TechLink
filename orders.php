<?php include('connect_1.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h3 class="mb-4">Submit New Order</h3>

    <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $customer_name = $_POST['customer_name'];
   $contact_number = $_POST['contact_number'];
   $device_details = $_POST['device_details'];
   $issue_description = $_POST['issue_description'];
   $technician_assigned = $_POST['technician_assigned'] ?? '';
   $status = $_POST['status'];
   $date_created = $_POST['date_created']; 

   $sql = "INSERT INTO orders (customer_name, contact_number, device_details, issue_description, technician_assigned, status, date_created)
          VALUES ('$customer_name', '$contact_number', '$device_details', '$issue_description', '$technician_assigned', '$status', '$date_created')";

 if ($conn->query($sql) === TRUE) {
    // Convert 09XXXXXXXXX → 639XXXXXXXXX
    $customer_number = preg_replace('/^0/', '63', $customer_number);

    // Your SMS API credentials
    $apikey = "f4f3186443c58cdb75af3f2699f6d765";
    $message = "Hello $customer_name! Your order has been successfully added. Our technician will contact you soon. - TechLink";

    // Build parameters
    $parameters = array(
        'apikey' => $apikey,
        'number' => $customer_number,
        'message' => $message,
        'sendername' => '' // Leave blank until approved
    );

    // Send request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://semaphore.co/api/v4/messages');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);
    curl_close($ch);

    // Optional: save API response for troubleshooting
    file_put_contents("sms_log.txt", date('Y-m-d H:i:s') . " | $customer_number | $output\n", FILE_APPEND);

    echo "<script>alert('Order added successfully and SMS sent!'); window.location='orders.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
}
?> 

    <form method="POST">
      <div class="mb-3">
        <label>Customer Name</label>
        <input type="text" name="customer_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Contact Number</label>
        <input type="text" name="contact_number" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Device Details</label>
        <textarea name="device_details" class="form-control" required></textarea>
      </div>
      <div class="mb-3">
        <label>Issue Description</label>
        <textarea name="issue_description" class="form-control" required></textarea>
      </div>
      <div class="mb-3">
        <label>Assigned Technician</label>
        <input type="text" name="technician_assigned" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Status</label>
         <select name="status" class="form-select">
          <option value="Received">Received</option>
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
          <option value="Delivered">Delivered</option>
         </select>
      </div>
      <input type="hidden" name="date_created" value="<?php echo date('Y-m-d H:i:s'); ?>">
      <button type="submit" class="btn btn-primary">Add Order</button>
      <a href="technicians.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</body>
</html>
