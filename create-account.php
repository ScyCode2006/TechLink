<?php
include('connect_1.php');

$message = ""; // For showing messages to user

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
              window.location.href = 'login.php';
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
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      overflow-y: scroll;
    }
    .register-box {
      background: #1e293b;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
    }
    .terms-box {
      background: #0f172a;
      border: 1px solid #334155;
      padding: 10px;
      border-radius: 5px;
      height: 120px;
      overflow-y: scroll;
      font-size: 13px;
      color: #e2e8f0;
    }
    a {
      color: #38bdf8;
      text-decoration: none;
    }
  </style>
</head>
<body>
<div class='register-box'>
  <h3 class='text-center mb-3'>Create Account</h3>

  <!-- PHP validation message -->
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

    <!-- Terms and Conditions (inside container) -->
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
    <p class='text-center mt-3'>Already have an account? <a href='login.php'>Login</a></p>
  </form>
</div>

<!-- Modal for Terms (optional popup) -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-dark">
      <div class="modal-header">
        <h5 class="modal-title" id="termsModalLabel">TechLink Gadget Repair Shop Terms</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>1.</strong> All devices should be legally owned by the customer.</p>
        <p><strong>2.</strong> TechLink is not responsible for lost files or data during repairs.</p>
        <p><strong>3.</strong> Payment is due once service is completed.</p>
        <p><strong>4.</strong> Devices left for over 60 days may be disposed of.</p>
        <p><strong>5.</strong> TechLink may update these terms at any time without prior notice.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>

</body>
</html>
