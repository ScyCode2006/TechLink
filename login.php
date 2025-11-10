<?php
ob_start(); // Prevents "headers already sent" issue
session_start();
include('connect_1.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailOrUsername = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Debug start
    echo "<p style='color:blue;'>Checking login for: $emailOrUsername</p>";

    $stmt = $conn->prepare("SELECT username, email, password FROM users WHERE email = ? OR username = ? LIMIT 1");
    if (!$stmt) {
        die("<p style='color:red;'>SQL error: " . $conn->error . "</p>");
    }

    $stmt->bind_param("ss", $emailOrUsername, $emailOrUsername);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        echo "<p style='color:green;'>User found: " . htmlspecialchars($row['username']) . "</p>";

        if ($password === $row['password']) {
            echo "<p style='color:green;'>Password matched! Redirecting...</p>";

            $_SESSION['username'] = $row['username'];
            header("Location: dashboard_1.php");
            exit("Redirecting to dashboard_1.php...");
        } else {
            echo "<p style='color:red;'>Incorrect password!</p>";
        }
    } else {
        echo "<p style='color:red;'>User not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Login - TechLink</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
  <style>
    body {
      background-color: floralwhite;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    .login-box {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      color: black;
    }
  </style>
</head>
<body>
<div class='login-box'>
  <h3 class='text-center mb-3 text-primary'>TechLink Login</h3>
  <form method='POST' action=''>
    <div class='mb-3'>
      <label class='form-label'>Username or Email</label>
      <input type='text' name='email' class='form-control' required>
    </div>
    <div class='mb-3'>
      <label class='form-label'>Password</label>
      <input type='password' name='password' class='form-control' required>
    </div>
    <button type='submit' class='btn btn-primary w-100'>Login</button>
    <p class='text-center mt-3 text-black'>Don’t have an account? <a href='create-account.php' class='text-info'>Create one</a></p>
  </form>
</div>
</body>
</html>
<?php ob_end_flush(); ?>
