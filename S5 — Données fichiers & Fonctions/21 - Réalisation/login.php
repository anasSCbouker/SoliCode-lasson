<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SoliCode Log</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
<div class="auth-card fade-in visible">

<div class="logo">
<span class="logo-blue">SoliCode</span><span class="logo-yellow">Log</span>
</div>
<h2 style="margin-bottom: 10px; color: var(--primary-blue);">Login</h2>


<div class="login-form">
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" class="form-control" autocomplete="off">
    </div>
    <div class="form-group">
        <label for="code">Access Code</label>
        <input type="password" id="code" class="form-control" autocomplete="off">
    </div>
    <button type="button" class="btn btn-primary btn-full">Sign In</button>
</div>
<div class="auth-footer">

<a href="index.php">Home</a>
</div>

</div>
</div>
</body>
</html>
