<?php
session_start();
include('connect_1.php');

// Redirect if not logged in
if (!isset($_SESSION['Customer_id'])) {
    header("Location: Customer_login.php");
    exit();
}

$Customer_id = $_SESSION['Customer_id'];

// Fetch customer info
$sql = "SELECT * FROM customer WHERE Customer_id = '$Customer_id'";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Dashboard - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar {
      background-color: #007bff;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: #fff !important;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .fix-card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      height: 420px;
      display: flex;
      flex-direction: column;
    }
    .fix-card img {
      width: 100%;
      height: 150px;
      object-fit: contain;
      background-color: #fff;
      padding: 10px;
    }
    .scroll-content {
      overflow-y: auto;
      padding: 1rem;
      flex-grow: 1;
    }
    .scroll-content::-webkit-scrollbar {
      width: 8px;
    }
    .scroll-content::-webkit-scrollbar-thumb {
      background-color: #0d6efd;
      border-radius: 10px;
    }
    .card-title {
      font-weight: bold;
      color: #0d6efd;
      text-align: center;
      margin-top: 0.5rem;
    }

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">
      <img src="logoss.png" alt="TechLink Logo" height="30" class="me-2">
      TechLink
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Profile</a></li>
        <li class="nav-item">
          <a class="nav-link text-danger fw-bold" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Device Fix Guides Section -->
<div class="container py-5">
  <h5 class="mb-4">Welcome, <?php echo htmlspecialchars($customer['Customer_name'] ?? 'Customer'); ?>!</h5>
  <h3 class="text-center mb-4">How to Fix Common Device Issues</h3>

  <div class="row g-4">
    <?php
    // Device repair guides
    $guides = [
      [
        "title" => "Fix a Phone That Won’t Turn On",
        "image" => "https://cdn-icons-png.flaticon.com/512/1048/1048943.png",
        "steps" => [
          "Check if the battery is charged.",
          "Try using a different charging cable or adapter.",
          "Press and hold Power + Volume Down buttons for 10 seconds.",
          "Remove and reinsert the battery (if removable).",
          "If still not working, visit a technician for motherboard inspection."
        ]
      ],
      [
        "title" => "Fix an Overheating Laptop",
        "image" => "https://cdn-icons-png.flaticon.com/512/894/894630.png",
        "steps" => [
          "Turn off the laptop and unplug it.",
          "Clean air vents and fans using compressed air.",
          "Apply new thermal paste to the CPU/GPU.",
          "Use a cooling pad for better airflow.",
          "Avoid placing it on beds or pillows."
        ]
      ],
      [
        "title" => "Fix Slow Internet on PC",
        "image" => "https://cdn-icons-png.flaticon.com/512/1041/1041916.png",
        "steps" => [
          "Restart your router and modem.",
          "Reconnect to your Wi-Fi network.",
          "Scan for malware using antivirus software.",
          "Disable unnecessary startup programs.",
          "Contact your internet provider if issues persist."
        ]
      ]
    ];
    ?>

    <?php foreach ($guides as $guide): ?>
      <div class="col-md-4 col-sm-6">
        <div class="card fix-card">
          <img src="<?= htmlspecialchars($guide['image']) ?>" alt="Device Image">
          <div class="scroll-content">
            <h5 class="card-title"><?= htmlspecialchars($guide['title']) ?></h5>
            <ul class="list-group list-group-flush mt-3">
              <?php foreach ($guide['steps'] as $step): ?>
                <li class="list-group-item small"><?= htmlspecialchars($step) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<!-- End of Device Fix Guides Section -->

<!-- Dashboard Content -->
<div class="container mt-5">
  <div class="row g-4">
    <!-- Orders Card -->
    <div class="col-md-4">
      <div class="card text-center p-4">
        <i class="bi bi-bag-check display-4 text-primary"></i>
        <h5 class="mt-3">My Orders</h5>
        <p>Track your service requests and technician updates.</p>
        <a href="customer_orders.php" class="btn btn-primary btn-sm">View Orders</a>
      </div>
    </div>

    <!-- Technicians Card -->
    <div class="col-md-4">
      <div class="card text-center p-4">
        <i class="bi bi-tools display-4 text-success"></i>
        <h5 class="mt-3">Technician Updates</h5>
        <p>See which technician is assigned to your order.</p>
        <a href="technician_status.php" class="btn btn-success btn-sm">View Updates</a>
      </div>
    </div>

    <!-- Profile Card -->
    <div class="col-md-4">
      <div class="card text-center p-4">
        <i class="bi bi-person-circle display-4 text-warning"></i>
        <h5 class="mt-3">My Profile</h5>
        <p>Update your personal information and preferences.</p>
        <a href="customer_profile.php" class="btn btn-warning btn-sm text-white">Edit Profile</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
