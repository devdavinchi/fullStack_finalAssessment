<?php
// public/login.php
require_once __DIR__ . '/../config/db.php';

if (is_logged_in()) {
    header("Location: index.php");
    exit();
}

$error = '';

if (isset($_POST['login_btn'])) {
    
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        // check users table
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - SMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #dcdcdc; font-family: sans-serif; }
        .login-box { background: white; padding: 40px; width: 350px; border: 2px solid #555; } /* No shadow, thick border */
        .login-box h2 { text-align: center; margin-bottom: 25px; color: #333; text-transform: uppercase; font-size: 1.2rem; letter-spacing: 1px; }
        .form-control { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #777; background: #fff; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 12px; background: #4a4a4a; color: white; border: none; cursor: pointer; transition: 0.2s; font-weight: bold; }
        .btn-login:hover { background: #333; }
        .error { color: #b00020; font-size: 0.9em; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Student Management</h2>
    
    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="login_btn" class="btn-login">Login</button>
    </form>
</div>

</body>
</html>
