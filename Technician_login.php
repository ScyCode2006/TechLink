<?php
session_start();
include('connect_1.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    //Change table name here if needed (technicians OR technician)
    $sql = $conn->prepare("SELECT * FROM technicians WHERE email = ?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            //Match your profile’s expected session name
            $_SESSION['Technician_id'] = $row['Technician_id'];
            $_SESSION['Technician_name'] = $row['Technician_name'];

            //Redirect to your actual dashboard file
            header("Location: Technicians.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Invalid password.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">No account found with that email.</div>';
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Technician Login - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 shadow-sm" style="max-width: 400px; margin:auto;">
    <h3 class="text-center mb-3 text-success">Technician Login</h3>
    <?php echo $message; ?>

    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Login</button>
    </form>
    <div class="text-center mt-3">
      <small>Don’t have an account? <a href="createacc_technician.php">Create one</a></small>
    </div>
  </div>
</div>

</body>
</html>
