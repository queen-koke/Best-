<?php
// File: index.php - Dynamic homepage with session handling
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : null;

// Check for signout success message
$signoutMessage = isset($_GET['signout']) && $_GET['signout'] == 'success' ? "👋 You've been signed out. See you soon!" : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>🌸 Kewakebt · Home</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .user-greeting {
      background: #fff0e8;
      border-radius: 50px;
      padding: 15px 20px;
      margin: 15px 0;
      text-align: center;
    }
    .welcome-back {
      font-size: 1.2rem;
      color: #da7a52;
    }
  </style>
</head>
<body>

<div class="kewakebt-card">
  <div class="page" style="text-align: center;">
    <div style="font-size: 3rem;">🍰🐣</div>
    <h1 class="brand-name">kewakebt</h1>
    <div class="welcome-text">✨ welcome, sweetie ✨</div>
    <div class="cute-badge">♡ cozy corner ♡</div>
    
    <?php if ($signoutMessage): ?>
      <div class="home-flash" style="background: #ffe0d0;"><?php echo htmlspecialchars($signoutMessage); ?></div>
    <?php endif; ?>
    
    <?php if ($isLoggedIn): ?>
      <div class="user-greeting">
        <div style="font-size: 2rem;">🎉</div>
        <div class="welcome-back">Hello, <?php echo htmlspecialchars($userName); ?>!</div>
        <p style="margin-top: 8px; color: #b87253;">You're logged in and ready to explore 🌸</p>
      </div>
      <div class="btn-group">
        <a href="dashboard.php" class="cute-btn cute-btn-primary">🌸 My Dashboard</a>
        <a href="signout.php" class="cute-btn cute-btn-outline">🚪 Sign Out</a>
      </div>
    <?php else: ?>
      <div class="sub-message">login to your nest or register — let's be friends!</div>
      
      <div style="margin: 0.8rem 0;">
        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='44' fill='%23FFE0D0'/%3E%3Ccircle cx='35' cy='42' r='5' fill='%2385492E'/%3E%3Ccircle cx='65' cy='42' r='5' fill='%2385492E'/%3E%3Cpath d='M44 63 Q50 72 56 63' stroke='%23C06A42' stroke-width='3' fill='none' stroke-linecap='round'/%3E%3C/svg%3E" alt="cute bear" style="width: 80px;">
      </div>
      
      <div class="btn-group">
        <a href="login_register.php?mode=login" class="cute-btn cute-btn-primary">🌸 Log in</a>
        <a href="login_register.php?mode=register" class="cute-btn cute-btn-outline">🍬 Register</a>
      </div>
    <?php endif; ?>
    
    <div class="footer-note">☆ simple & sweet ☆</div>
  </div>
</div>

</body>
</html>