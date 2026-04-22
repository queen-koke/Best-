<?php
// File: dashboard.php - Protected dashboard after successful login
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌸 Kewakebt · Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .user-card {
      background: #fff0e8;
      border-radius: 50px;
      padding: 20px;
      margin: 20px 0;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="kewakebt-card">
  <div class="page" style="text-align: center;">
    <div style="font-size: 3rem;">🎉✨</div>
    <h1 class="brand-name">Welcome, <?php echo htmlspecialchars($userName); ?>!</h1>
    
    <div class="user-card">
      <p>🌸 You're successfully logged in! 🌸</p>
      <p style="margin-top: 10px; font-size: 0.9rem;">📧 <?php echo htmlspecialchars($userEmail); ?></p>
    </div>
    
    <div style="margin: 1rem 0;">
      <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='44' fill='%23FFE0D0'/%3E%3Ccircle cx='35' cy='42' r='5' fill='%2385492E'/%3E%3Ccircle cx='65' cy='42' r='5' fill='%2385492E'/%3E%3Cpath d='M44 63 Q50 72 56 63' stroke='%23C06A42' stroke-width='3' fill='none' stroke-linecap='round'/%3E%3C/svg%3E" alt="cute bear" style="width: 100px;">
    </div>
    
    <div class="btn-group">
      <a href="index.php" class="cute-btn cute-btn-primary">🏠 Home</a>
      <a href="signout.php" class="cute-btn cute-btn-outline">🚪 Sign Out</a>
    </div>
    <div class="footer-note">☆ stay cozy, stay cute ☆</div>
  </div>
</div>

</body>
</html>