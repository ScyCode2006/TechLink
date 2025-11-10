<?php
include('connect_1.php'); // your database connection file

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['Customer_name'];
    $email = $_POST['Customer_email'];
    $password = $_POST['Customer_password'];
    $phone = $_POST['Customer_phone'];
    $address = $_POST['Customer_address'];

    // Encrypt password before saving
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = "SELECT * FROM customer WHERE Customer_email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        $message = "<div class='alert alert-danger'>Email already registered!</div>";
    } else {
        $sql = "INSERT INTO customer (Customer_name, Customer_email, Customer_password, Customer_phone, Customer_address) 
                VALUES ('$name', '$email', '$hashed_password', '$phone', '$address')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>Account created successfully! <a href='Customer_login.php'>Login here</a>.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Customer Account - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card p-4" style="max-width: 500px; width: 100%;">
    <div class="text-center mb-3">
      <img src="Newth.png" alt="TechLink Logo" height="100">
      <h4 class="mt-2"><b>Create Your Account</b></h4>
    </div>

    <?php echo $message; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="Customer_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="Customer_email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="Customer_password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="Customer_phone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="Customer_address" class="form-control" rows="2" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary w-100">Create Account</button>

      <div class="text-center mt-3">
        <small>Already have an account? <a href="Customer_login.php">Login here</a></small>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
