<?php
// Start session to check if user is logged in
session_start();

// Redirect to login page if no user session
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechLink Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #0f172a;
      color: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }
    .sidebar {
      height: 100vh;
      background-color: #1e293b;
      padding-top: 20px;
    }
    .sidebar a {
      color: #94a3b8;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      border-radius: 8px;
    }
    .sidebar a.active, .sidebar a:hover {
      background-color: #2563eb;
      color: white;
    }
    .card {
      background-color: #1e293b;
      border: none;
      border-radius: 10px;
      color: #f1f5f9;
    }
    .table {
      color: #f1f5f9;
    }
    .table thead {
      color: #93c5fd;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block sidebar">
      <div class="text-center mb-4">
        <h4 class="bi bi-gear me-2">TechLink</h4>
      </div>
      <a href="dashboard_1.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</a>
      <a href="orders.php"><i class="bi bi-bag-check me-2"></i> Orders</a>
      <a href="technicians.php"><i class="bi bi-person-gear me-2"></i> Technicians</a>
      <a href="customer.php"><i class="bi bi-people me-2"></i> Customers</a>
      <a href="inventory.php"><i class="bi bi-box-seam me-2"></i> Inventory</a>
      <a href="reports.php"><i class="bi bi-graph-up me-2"></i> Reports</a>
      <a href="settings.php"><i class="bi bi-gear me-2"></i> Settings</a>
    </nav>

    <!-- Main Content -->
    <main class="col-md-10 ms-sm-auto px-md-4 mt-4">
    <div class="container mt-4">
  <div class="d-flex justify-content-between flex-wrap align-items-center mb-4">
    <h2>Dashboard</h2>
    
    <div class="dropdown">
      <button class="btn btn-outline-light btn-sm dropdown-toggle" 
              type="button" 
              id="profileMenuButton" 
              data-bs-toggle="dropdown" 
              aria-expanded="false">
        <i class="bi bi-person-circle"></i>
        <?php echo htmlspecialchars($_SESSION['username']); ?>
      </button>

      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileMenuButton">
        <li><a class="dropdown-item" href="#">Profile</a></li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form action="logout.php" method="post" class="m-0">
            <button type="submit" name="logout" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>

  <p>Welcome to your dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

      <!-- Dashboard Cards -->
      <div class="row g-3">
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Current Orders</h6>
            <h3>0</h3>
            <small class="text-success">No orders yet</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Completed</h6>
            <h3>0</h3>
            <small class="text-info">None</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Technicians Online</h6>
            <h3>0</h3>
            <small class="text-warning">No available technician</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Revenue</h6>
            <h3>0</h3>
            <small class="text-success">Not available this time</small>
          </div>
        </div>
      </div>

      <!-- Content Placeholders -->
      <div class="row g-3 mt-4">
        <div class="col-md-6">
          <div class="card p-3">
            <h4>Order Status</h4>
            <p>Display the completion process of customers</p>
            <small class="text-warning">No Status yet</small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card p-3">
            <h4>Revenue Overview</h4>
            <p>Revenue Track</p>
            <small class="text-warning">No Status yet</small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card p-3">
            <h4>Recent Orders</h4>
            <table class="table table-dark table-hover align-middle">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Device</th>
                  <th>Issue</th>
                  <th>Technician</th>
                </tr>
              </thead>
            </table>
            <small class="text-warning">No Status yet</small>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card p-3">
            <h4>Stock Alerts</h4>
            <small class="text-warning">No Status yet</small>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

</body>
</html>
