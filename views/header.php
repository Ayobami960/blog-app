<?php
session_abort();
session_start();
$user = $_SESSION['user'] ?? null;

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Next dev Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Next<b>blog</b></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link active" href="../views/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Articles</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>

          <li class="nav-item"><a class="nav-link" href="../views/postForm.php"><i class="bi bi-plus-circle text-primary"></i> Post</a></li>





          <?php if ($user) { ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle ms-3 " href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- <?php echo htmlspecialchars($user['email']) ?> -->
                <span class="badge rounded-circle bg-primary text-white text-uppercase" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                  <?php echo strtoupper(substr($user['email'], 0, 2)); ?>
                </span>

              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <?php if ($user['is_admin']) { ?>
                  <li><a class="dropdown-item" href="../views/categoryForm.php"><i class="bi bi-plus-circle text-primary"></i> Category</a></li>
                  <li> <a class="dropdown-item" href="../views/dashboard/adminpage.php" target="_blank" rel="noopener noreferrer">Dashboard</a> </li>
                  <li><a class="dropdown-item" href="handleUser.php">Handle User</a></li>
                  <li><a class="dropdown-item" href="handlePost.php">Handle Post</a></li>
                <?php } ?>

                <li><a class="dropdown-item" href="../views/change_password.php">Change Password</a></li>
                <li><a class="dropdown-item" href="../controllers/logout.php">Logout</a></li>

              </ul>
            </li>
          <?php } else { ?>
            <li class="nav-item">
              <a class="btn btn-primary ms-3" href="login.php">Login</a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>