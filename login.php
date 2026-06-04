<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login</title>

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-container">

  <form class="auth-form" action="backend/login-process.php" method="POST">

    <h2>Welcome Back</h2>

    <p>Login to continue your journey.</p>

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>

    <span>
      Don’t have an account?
      <a href="register.php">Register</a>
    </span>

  </form>

</div>

</body>
</html>