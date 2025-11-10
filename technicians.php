<?php
session_start();
include('connect_1.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Technician Jobs - TechLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background-color: #212529;
      color: white;
      padding-top: 20px;
      position: fixed;
      width: 220px;
    }
    .sidebar a {
      color: #ccc;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }
    .sidebar a:hover {
      background-color: #343a40;
      color: #fff;
    }
    .main-content {
      margin-left: 240px;
      padding: 30px;
    }
    .table th {
      background-color: #212529 !important;
      color: white !important;
    }
    td, th {
      vertical-align: middle !important;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4"><i class="bi bi-tools"></i> TechLink</h4>
    <a href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-briefcase me-2"></i> My Jobs</a>
    <a href="Tprofile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
    <a href="Technician_login.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
  </div>

  <div class="main-content">
    <div class="container">
      <h3 class="mb-4">My Service Jobs</h3>

      <!-- Success Alert -->
      <?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>Success!</strong> Job added successfully.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Jobs Table -->
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Contact</th>
            <th>Service Type</th>
            <th>Address</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Update</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!isset($_SESSION['Technician_id'])) {
            echo "<tr><td colspan='8' class='text-center text-danger'>Technician not logged in.</td></tr>";
          } else {
            $Technician_id = $_SESSION['Technician_id'];
            $sql = "SELECT * FROM technician WHERE Technician_id = '$Technician_id'";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                if (empty($row['Customer_name'])) continue;

                echo "
                <tr>
                  <td>{$row['Order_id']}</td>
                  <td>{$row['Customer_name']}</td>
                  <td>{$row['Contact_number']}</td>
                  <td>{$row['Service_type']}</td>
                  <td>{$row['Address']}</td>
                  <td>{$row['Status']}</td>
                  <td>{$row['Notes']}</td>
                  <td>
                    <form action='update_job.php' method='POST' class='d-flex'>
                      <input type='hidden' name='job_id' value='{$row['Order_id']}'>
                      <select name='status' class='form-select form-select-sm me-2'>
                        <option value='Pending' " . ($row['Status']=='Pending' ? 'selected' : '') . ">Pending</option>
                        <option value='In Progress' " . ($row['Status']=='In Progress' ? 'selected' : '') . ">In Progress</option>
                        <option value='Completed' " . ($row['Status']=='Completed' ? 'selected' : '') . ">Completed</option>
                      </select>
                      <button type='submit' class='btn btn-primary btn-sm'>Save</button>
                    </form>
                  </td>
                </tr>";
              }
            } else {
              echo "<tr><td colspan='8' class='text-center text-muted'>No jobs found.</td></tr>";
            }
          }
          ?>
        </tbody>
      </table>

      <a href="add_job.php" class="btn btn-success">Add New Job</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
