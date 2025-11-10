<?php
session_start();
include('connect_1.php');

// Redirect if not logged in
if (!isset($_SESSION['Technician_id'])) {
  header("Location: Technician_login.php");
  exit();
}

$Technician_id = $_SESSION['Technician_id'];

// Fetch technician data safely
$sql = "SELECT * FROM technicians WHERE Technician_id = '$Technician_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  $user = $result->fetch_assoc();
} else {
  $user = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">TechLink</a>
    <div class="d-flex">
      <a href="Technicians.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
      <a href="Technician_login.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body text-center p-5">

      <?php if ($user): ?>
        <img 
          src="<?php echo !empty($user['profile']) ? htmlspecialchars($user['profile']) : 'default_avatar.png'; ?>" 
          alt="Profile Picture" 
          class="rounded-circle mb-3" width="150" height="150" 
          style="object-fit: cover;">

        <form action="upload_profile_image.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <input type="file" name="profile" accept="image/*" class="form-control w-50 mx-auto" required>
          </div>
          <button type="submit" class="btn btn-outline-primary btn-sm">Upload New Photo</button>
        </form>

        <h3 class="mt-4 mb-1"><?php echo htmlspecialchars($user['Technician_name'] ?? ''); ?></h3>
        <p class="text-muted"><?php echo htmlspecialchars($user['specialization'] ?? ''); ?></p>

        <hr class="my-4">

        <div class="row text-start justify-content-center">
          <div class="col-md-6">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? ''); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address'] ?? ''); ?></p>
            <p><strong>Date Joined:</strong> <?php echo htmlspecialchars($user['Created_at'] ?? ''); ?></p>
          </div>
        </div>

        <a href="edit_profile.php" class="btn btn-primary mt-3 px-4">Edit Profile</a>

      <?php else: ?>
        <div class="alert alert-danger">
          No profile data found for your account.
        </div>
      <?php endif; ?>
      
    </div>
  </div>
</div>

</body>
</html>
