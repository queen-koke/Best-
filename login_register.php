<?php
// File: login_register.php - Unified Login & Registration Page
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$mode = isset($_GET['mode']) && $_GET['mode'] === 'register' ? 'register' : 'login';
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $action = $_POST['action'] ?? 'login';
    
    if ($action === 'login') {
        // LOGIN PROCESS
        if (empty($name) || empty($password)) {
            $message = "🌸 Please enter your name and password!";
            $messageType = 'error';
        } else {
            $sql = "SELECT id, name, email, password FROM users WHERE name = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $message = "💔 Wrong password! Try again.";
                    $messageType = 'error';
                }
            } else {
                $message = "😢 \"$name\" not found. Would you like to register?";
                $messageType = 'error';
            }
            $stmt->close();
        }
    } else {
        // REGISTER PROCESS
        if (empty($name)  empty($email)  empty($password)) {
            $message = "🌸 Please fill in all fields!";
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "📧 Please enter a valid email address!";
            $messageType = 'error';
        } elseif (strlen($password) < 3) {
            $message = "🌟 Password must be at least 3 characters!";
            $messageType = 'error';
        } else {
            // Check if name or email already exists
            $checkSql = "SELECT id FROM users WHERE name = ? OR email = ?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $name, $email);
            $checkStmt->execute();
            $checkStmt->store_result();
            
            if ($checkStmt->num_rows > 0) {
                $message = "🍬 Name or email already exists! Try logging in instead 💖";
                $messageType = 'error';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertSql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                $insertStmt = $conn->prepare($insertSql);
                $insertStmt->bind_param("sss", $name, $email, $hashedPassword);
                
                if ($insertStmt->execute()) {
                    $message = "🎀 Hooray! $name, registration successful! 🎀";
                    $messageType = 'success';
                    // Switch to login mode after successful registration
                    $mode = 'login';
                } else {
                    $message = "💔 Something went wrong. Please try again!";
                    $messageType = 'error';
                }
                $insertStmt->close();
            }
            $checkStmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🌸 Kewakebt · <?php echo $mode === 'login' ? 'Login' : 'Register'; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kewakebt-card">
  <div class="page">
    <h2 class="brand-name" style="font-size: 2rem; text-align: center;">🌸 kewakebt</h2>
    
    <?php if ($message): ?>
      <div class="status-bubble <?php echo $messageType === 'error' ? 'status-error' : ''; ?>" style="display: block;">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>
    
    <div class="form-panel">
      <form method="POST" action="">
        <div class="input-field">
          <label>🧸 Full Name</label>
          <input type="text" name="name" placeholder="e.g., Lily, Mochi, Leo" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>
        
        <?php if ($mode === 'register'): ?>
        <div class="input-field">
          <label>📧 Email Address</label>
          <input type="email" name="email" placeholder="hello@cute.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <?php endif; ?>
        
        <div class="input-field">
          <label>🔐 Password</label>
          <input type="password" name="password" placeholder="••••••" required>
        </div>
        
        <input type="hidden" name="action" value="<?php echo $mode; ?>">
        
        <div class="btn-group">
          <button type="submit" class="cute-btn cute-btn-primary">
            <?php echo $mode === 'login' ? '🌸 Login 🌸' : '💖 Register 💖'; ?>
          </button>
          <a href="index.php" class="cute-btn cute-btn-outline">🏠 Home</a>
        </div>
      </form>
      
      <div class="toggle-link">
        <?php if ($mode === 'login'): ?>
          <a href="login_register.php?mode=register">✨ Create new account →</a>
        <?php else: ?>
          <a href="login_register.php?mode=login">🔐 Already have an account? Login →</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="footer-note">🌸 every login is a warm hug</div>
  </div>
</div>

</body>
</html>