<?php
include('connect_1.php'); // Your database connection

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM technicians WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = '<div class="alert alert-danger">Email already registered!</div>';
    } else {
        $sql = $conn->prepare("INSERT INTO technicians (name, email, phone, password, created_at) VALUES (?, ?, ?, ?, NOW())");
        $sql->bind_param("ssss", $name, $email, $phone, $password);

        if ($sql->execute()) {
            $message = '<div class="alert alert-success">Account created successfully! <a href="Technician_login.php">Login here</a>.</div>';
        } else {
            $message = '<div class="alert alert-danger">Error creating account. Please try again.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Technician Account - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .register-card {
      max-width: 450px;
      margin: 50px auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: #0d6efd;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="register-card">
      <div class="text-center mb-4">
        <img src="techlink_logo.png" alt="TechLink Logo" width="60">
        <div class="logo">TechLink Technician Signup</div>
      </div>

      <?php echo $message; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Create Account</button>
      </form>

      <div class="text-center mt-3">
        <small>Already have an account? <a href="Technician_login.php">Login here</a></small>
      </div>
    </div>
  </div>

</body>
</html>
