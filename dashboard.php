<?php
require_once __DIR__ . '/init.php';

if (!SessionManager::isLoggedIn()) {
    header('Location: auth.php#signin');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SAB Auto Glass</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <header class="header">
    <div class="container header-container">
      <a href="index.html" class="logo">
        <img src="logo.jpeg" alt="SAB Auto Glass" class="logo-image">
      </a>
      <nav class="nav">
        <ul class="nav-list">
          <li><a href="#" class="nav-link active">Dashboard</a></li>
          <li><a href="#" class="nav-link">Appointments</a></li>
          <li><a href="#" class="nav-link">Services</a></li>
          <li><a href="logout.php" class="nav-link">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="hero" style="padding-top:120px; min-height:auto;">
    <div class="container">
      <h1 class="hero-title">Welcome, <?php echo htmlspecialchars(SessionManager::get('user_name', 'User')); ?>!</h1>
      <p class="hero-description">Manage your auto glass services and appointments in one place.</p>
    </div>
  </section>
</body>
</html>