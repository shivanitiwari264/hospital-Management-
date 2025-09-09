<?php /* header.php */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>S.T. Hospital — Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous"/>

  <style>
    :root{
      --brand-1: #0d6efd;
      --brand-2: #0b2a45;
      --muted:#6c757d;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg,#f7fbff,#eef6ff);
      color:#222;
      -webkit-font-smoothing:antialiased;
    }
    .navbar {
      background: linear-gradient(90deg,var(--brand-2),var(--brand-1));
    }
    .navbar .nav-link { color: rgba(255,255,255,0.95) !important; }
    .navbar .navbar-brand { font-weight:600; letter-spacing:0.2px; color:#fff !important; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fa-solid fa-hospital"></i> &nbsp;S.T. Hospital</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <!-- Existing menu items -->
        <li class="nav-item"><a class="nav-link" href="patients_add.php"><span class="nav-icon bg-primary"><i class="fa-solid fa-bed-pulse"></i></span> Admit</a></li>
        <li class="nav-item"><a class="nav-link" href="patients_list.php"><span class="nav-icon bg-success"><i class="fa-solid fa-list-check"></i></span> Patients</a></li>
        <li class="nav-item"><a class="nav-link" href="doctors_add.php"><span class="nav-icon bg-warning"><i class="fa-solid fa-user-doctor"></i></span> Add Doctor</a></li>
        <li class="nav-item"><a class="nav-link" href="doctors_list.php"><span class="nav-icon bg-info"><i class="fa-solid fa-user-md"></i></span> Doctors</a></li>
        <li class="nav-item"><a class="nav-link" href="departments_add.php"><span class="nav-icon bg-secondary"><i class="fa-solid fa-sitemap"></i></span> Departments</a></li>
        <li class="nav-item"><a class="nav-link" href="beds_add.php"><span class="nav-icon bg-danger"><i class="fa-solid fa-bed"></i></span> Beds</a></li>
        <li class="nav-item"><a class="nav-link" href="bill.php"><span class="nav-icon bg-dark"><i class="fa-solid fa-file-invoice-dollar"></i></span> Bills</a></li>
        <li class="nav-item"><a class="nav-link" href="beds_dashboard.php"><span class="nav-icon bg-primary"><i class="fa-solid fa-bed"></i></span> Beds & Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="Patient_History.php"><span class="nav-icon bg-success"><i class="fa-solid fa-file-medical"></i></span> Patient History</a></li>

        <!-- 3-dot dropdown menu -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="fa-solid fa-ellipsis-vertical"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="dashboard.php"><i class="fa-solid fa-gauge-high me-1"></i> Dashboard</a></li>
            <li><a class="dropdown-item" href="login.php"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</a></li>
            
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
