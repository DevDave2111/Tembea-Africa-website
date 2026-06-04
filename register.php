<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Register</title>

  <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="auth-container">

  <form class="auth-form" action="backend/register-process.php" method="POST">

    <h2>Create Account</h2>

    <input 
      type="text" 
      name="name" 
      placeholder="Full Name"
      required
    >

    <input 
      type="email" 
      name="email" 
      placeholder="Email Address"
      required
    >

    <!-- PASSWORD -->

    <input 
      type="password" 
      name="password" 
      id="password"
      placeholder="Password"
      required
    >

    <!-- PASSWORD STRENGTH -->

    <div id="strengthMessage"></div>

    <button type="submit">
      Register
    </button>

    <p>
      Already have an account?
      <a href="login.php">Login</a>
    </p>

  </form>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>