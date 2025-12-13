<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>

<div class="background"></div>

<div class="login-box">
    <h2>Register</h2>

    <form action="proses_register.php" method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
            <span class="icon">📛</span>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
            <span class="icon">🔒</span>
        </div>

        <button type="submit" class="btn-login">Register</button>

        <p class="register-text">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>
