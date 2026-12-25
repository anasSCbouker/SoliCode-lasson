<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SoliCode Log</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="logo">
            <span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span>
        </div>
        <h2>Login</h2>
        <p class="auth-subtitle">SoliCode Affiliates Portal</p>

        <form action="#" method="POST" class="login-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="example@solicode.ma">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="button" class="btn btn-primary btn-full">Sign In</button>
        </form>

        <div class="auth-footer">
            <a href="#">Forgot password?</a>
            <span> | </span>
            <a href="index.php">Home</a>
        </div>
    </div>
</div>
</body>
</html>
