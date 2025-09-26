<?php
require_once 'includes/auth.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($fullName) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        $result = registerUser($fullName, $email, $password);
        if ($result['success']) {
            $success = $result['message'] . ' Redirecting...';
            header('refresh:1;url=dashboard.php');
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coffee Bliss - Sign Up</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
  <div class="auth-container">
    <a href="index.php" class="back-icon" title="Back to Home" style="position:absolute;left:1.5rem;top:1.5rem;font-size:1.5rem;color:#6b4226;text-decoration:none;"><i class="fa fa-arrow-left"></i></a>
    <div class="auth-logo">
      <a href="index.php" style="text-decoration:none;color:inherit;">
        <span class="logo-icon">☕</span>
      </a>
      <span class="logo-text">Coffee Bliss</span>
    </div>
    <h2>Sign Up</h2>
    
    <?php if ($error): ?>
      <div class="form-feedback error" style="color: #e74c3c; background: #fdf2f2; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="form-feedback success" style="color: #27ae60; background: #f2fdf5; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="signup.php">
      <div class="input-group">
        <input type="text" name="full_name" placeholder="Full Name" required autocomplete="name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
      </div>
      <div class="input-group">
        <input type="email" name="email" placeholder="Email" required autocomplete="username" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Password" required autocomplete="new-password" id="signupPassword">
      </div>
      <button type="submit" class="btn">Sign Up</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
  <script>
    function togglePassword(id, el) {
      const input = document.getElementById(id);
      if (input.type === 'password') {
        input.type = 'text';
        el.textContent = '🙈';
      } else {
        input.type = 'password';
        el.textContent = '👁️';
      }
    }
  </script>
</body>
</html>
