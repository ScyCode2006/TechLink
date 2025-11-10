<?php
include('connect_1.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $agree = isset($_POST['agree']);

  if (!$agree) {
    $message = "<div class='alert alert-danger'>You must agree to the Terms and Conditions before creating an account.</div>";
  } else {
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
      echo "<script>
              alert('Account created successfully! You can now log in.');
              window.location.href = 'Technician_login.php';
            </script>";
      exit();
    } else {
      $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Create Account - TechLink</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
  <style>
    body {
      background-color: #0f172a;
      color: white;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      padding: 40px 20px;
      overflow-y: auto;
    }

    .register-box {
      background: #1e293b;
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 100%;
      margin: 0 auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .terms-box {
      background: #0f172a;
      padding: 10px 15px;
      border-radius: 5px;
      font-size: 0.9rem;
      height: auto;
      overflow: visible;
    }

    .form-check-label {
      font-size: 0.9rem;
    }

    a {
      color: #38bdf8;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      body {
        padding: 20px 10px;
      }
      .register-box {
        padding: 20px;
        width: 100%;
      }
      .terms-box {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>
  <div class='register-box'>
    <h3 class='text-center mb-3'>Create Account</h3>

    <?php if (!empty($message)) echo $message; ?>

    <form method='POST' action=''>
      <div class='mb-3'>
        <label class='form-label'>Username</label>
        <input type='text' name='username' class='form-control' required>
      </div>

      <div class='mb-3'>
        <label class='form-label'>Email</label>
        <input type='email' name='email' class='form-control' required>
      </div>

      <div class='mb-3'>
        <label class='form-label'>Password</label>
        <input type='password' name='password' class='form-control' required>
      </div>

      <div class='mb-3'>
        <label class='form-label'>Terms and Conditions</label>
        <div class='terms-box'>
          <p><strong>TechLink Gadget Repair Shop – Terms and Conditions</strong></p>
          <p>1. By creating an account, you agree to use TechLink’s repair services responsibly and provide accurate information.</p>
          <p>2. All gadgets submitted for repair must be owned by the customer or have proper authorization.</p>
          <p>3. TechLink is not liable for data loss; customers are advised to back up their devices before repair.</p>
          <p>4. Quotation and turnaround time depend on parts availability and issue complexity.</p>
          <p>5. Payment is required upon successful completion of repairs. Unclaimed devices after 60 days may be considered abandoned.</p>
          <p>6. TechLink reserves the right to suspend or remove accounts found violating service policies or engaging in fraudulent activity.</p>
          <p>7. Any disputes will be handled in accordance with local laws and regulations applicable to service providers in Biliran Province.</p>
        </div>

        <div class='form-check mt-2'>
          <input class='form-check-input' type='checkbox' id='agree' name='agree'>
          <label class='form-check-label' for='agree'>
            I have read and agree to the Terms and Conditions
          </label>
        </div>
      </div>

      <button type='submit' class='btn btn-primary w-100'>Create Account</button>

      <p class='text-center mt-3'>
        Already have an account? <a href='login.php'>Login</a>
      </p>
    </form>
  </div>

  <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>
