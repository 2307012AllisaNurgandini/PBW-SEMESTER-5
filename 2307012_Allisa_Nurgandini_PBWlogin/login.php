<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="background"></div>

<div class="login-box">
    <h2>Login</h2>

    <form action="proses_login.php" method="POST">
        
        <div class="input-group">
            <label>username</label>
            <input type="text" name="username" required>
            <span class="icon">📧</span>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
            <span class="icon">🔒</span>
        </div>

        <div class="options">
            <label>
                <input type="checkbox"> Remember me
            </label>
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-login">Login</button>

        <p class="register-text">
            Don't have an account? <a href="register.php">Register</a>
        </p>
    </form>
</div>

</body>
</html>
