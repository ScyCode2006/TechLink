<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Makes it responsive -->
  <title>TechLink Login Portal</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 10px;
    }

    .header-section {
      text-align: center;
      margin-bottom: 1.5rem; /* smaller gap to cards */
    }

    .header-section img {
      width: 180px; /* smaller logo */
      margin-bottom: 0.5rem; /* tighten space under logo */
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      margin-top: 0rem;
      padding: 25px;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .logo {
      font-weight: bold;
      font-size: 2.1rem;
      color: #0d6efd;
      margin-top: 0rem;
      margin-bottom: 0rem; /* tighten gap */
    }

    .login-type-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 18px;
      width: 100%;
      max-width: 900px;
    }

    @media (max-width: 576px) {
      .header-section img {
        width: 140px;
      }
      .logo {
        font-size: 1.5rem;
      }
      .card {
        padding: 20px;
      }
    }
  </style>
</head>

<body>

  <div class="text-center mb-5">
    <img src="Newth.png" alt="TechLink Logo" width="250" class="mb-0">
    <div class="logo">TechLink Portal</div>
    <p class="text-muted">Select your login type</p>
  </div>

  <div class="login-type-container">
    <!-- Admin -->
    <div class="card text-center p-4">
      <i class="bi bi-person-gear fs-1 text-primary"></i>
      <h5 class="mt-3">Admin Login</h5>
      <a href="dashboard_1.php" class="btn btn-primary w-100 mt-2">Go to Admin Login</a>
      <small class='text-center mt-3 text-black'>Don’t have an account? <a href='create-account.php' class='text-info'>Create one</a></small>
    </div>

    <!-- Technician -->
    <div class="card text-center p-4">
      <i class="bi bi-tools fs-1 text-success"></i>
      <h5 class="mt-3">Technician Login</h5>
      <a href="Technician_login.php" class="btn btn-success w-100 mt-2">Go to Technician Login</a>
      <small class="mt-2 d-block">Don’t have an account? 
        <a href="Tregister.php">Create one</a>
      </small>
    </div>

    <!-- Customer -->
    <div class="card text-center p-4">
      <i class="bi bi-person-badge fs-1 text-info"></i>
      <h5 class="mt-3">Customer Login</h5>
      <a href="Customer_login.php" class="btn btn-info w-100 mt-2">Go to Customer Login</a>
      <small class='text-center mt-3 text-black'>Don’t have an account? <a href='CustomerCreate_Account.php' class='text-info'>Create one</a></small>
    </div>
  </div>

</body>
</html>
