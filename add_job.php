<?php
session_start();
include('connect_1.php');

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // path to PHPMailer autoload file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $Technician_id = $_SESSION['Technician_id'];
  $Customer_name = $_POST['Customer_name'];
  $Contact_number = $_POST['Contact_number'];
  $Service_type = $_POST['Service_type'];
  $Address = $_POST['Address'];
  $Status = $_POST['Status'];
  $Notes = $_POST['Notes'];

  //ADD a field for customer email in your form later
  $Customer_email = $_POST['Customer_email'];

  $sql = "INSERT INTO technician (Technician_id, Customer_name, Contact_number, Service_type, Address, Status, Notes)
          VALUES ('$Technician_id', '$Customer_name', '$Contact_number', '$Service_type', '$Address', '$Status','$Notes')";
  
  if ($conn->query($sql) === TRUE) {
    // Get the inserted job ID
    $Order_id = $conn->insert_id;

    $mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'scyrilfalguera@gmail.com'; // your Gmail
    $mail->Password = 'xxwb deyg vpif zkak';         // 16-char app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('scyrilfalguera@gmail.com', 'TechLink');
    $mail->addAddress($Customer_email, $Customer_name);

    $mail->isHTML(true);
    $mail->Subject = 'Your TechLink Service Job Confirmation';
    $mail->Body = "
      <h3>Hello $Customer_name,</h3>
      <p>Your service job has been successfully added. Here are the details:</p>
      <table border='1' cellpadding='8' cellspacing='0'>
        <tr><td><strong>Order ID</strong></td><td>$Order_id</td></tr>
        <tr><td><strong>Service Type</strong></td><td>$Service_type</td></tr>
        <tr><td><strong>Address</strong></td><td>$Address</td></tr>
        <tr><td><strong>Status</strong></td><td>$Status</td></tr>
        <tr><td><strong>Notes</strong></td><td>$Notes</td></tr>
      </table>
      <p>Thank you for choosing <b>TechLink</b>. Our technician will contact you soon.</p>
      <p>– TechLink Team</p>
    ";

    $mail->send();
    echo "✅ Email sent successfully!";
} catch (Exception $e) {
    echo "⚠️ Email not sent. Mailer Error: {$mail->ErrorInfo}";
}

}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Job - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

  <div class="container">
    <h3 class="mb-4">Add New Job</h3>
    <form method="POST">
      <div class="mb-3">
        <label>Customer Name</label>
        <input type="text" name="Customer_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Customer Email</label>
        <input type="email" name="Customer_email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Contact Number</label>
        <input type="text" name="Contact_number" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Service Type</label>
        <input type="text" name="Service_type" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Address</label>
        <input type="text" name="Address" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Status</label>
        <select name="Status" class="form-select">
          <option value="Pending">Received</option>
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Notes (Optional)</label>
        <textarea name="Notes" class="form-control"></textarea>
      </div>

      <button type="submit" class="btn btn-success">Save Job</button>
      <a href="technicians.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</body>
</html>
