<?php
require_once 'config/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!$terms) {
        $error = 'You must agree to the Terms of Service';
    } else {
        try {
            $db = getDB();
            
            // Check if email exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'Email already registered. <a href="login.php">Login here</a>';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user
                $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $hashed_password]);
                
                $user_id = $db->lastInsertId();
                
                // Auto login
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                
                // Redirect to home
                header('Location: index.php');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Registration failed: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | SoilGuardian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .main-header { background: linear-gradient(135deg, #1a3c15, #0d2610); color: white; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo h1 { font-size: 1.5rem; }
        .logo i { color: #c8e6b5; }
        .nav-links { display: flex; list-style: none; gap: 1.5rem; }
        .nav-links a { color: white; text-decoration: none; }
        .auth-container { max-width: 500px; margin: 60px auto; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .auth-container h1 { text-align: center; margin-bottom: 10px; color: #2d5a27; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-family: 'Poppins', sans-serif; }
        .checkbox-group { margin: 20px 0; }
        .checkbox-group label { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .btn-signup { width: 100%; padding: 14px; background: #4caf50; color: white; border: none; border-radius: 10px; font-size: 1rem; font-weight: 600; cursor: pointer; }
        .btn-signup:hover { background: #2d5a27; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #4caf50; text-decoration: none; }
        .alert-error { background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .main-footer { background: #1a3c15; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; gap: 0; } .main-header { flex-direction: column; gap: 1rem; } .nav-links { flex-wrap: wrap; justify-content: center; } }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="logo"><h1><i class="fas fa-seedling"></i> SoilGuardian</h1><p>Protecting Earth's Living Skin</p></div>
        <nav><ul class="nav-links"><li><a href="index.php">Home</a></li><li><a href="login.php">Login</a></li></ul></nav>
    </header>
    
    <div class="auth-container">
        <h1>Create Account 🌿</h1>
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-group"><label>First Name *</label><input type="text" name="first_name" required></div>
                <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" required></div>
            </div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password *</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Confirm Password *</label><input type="password" name="confirm_password" required></div>
            <div class="checkbox-group"><label><input type="checkbox" name="terms" required> I agree to the Terms of Service</label></div>
            <button type="submit" class="btn-signup">Create Account</button>
        </form>
        <div class="login-link">Already have an account? <a href="login.php">Login</a></div>
    </div>
    
    <footer class="main-footer"><p>&copy; <?php echo date('Y'); ?> SoilGuardian Initiative</p></footer>
</body>
</html>