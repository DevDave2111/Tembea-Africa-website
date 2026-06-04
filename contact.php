<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Contact</title>

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="page-header">

  <h1>Contact Us</h1>

  <p>
    We'd love to help you plan your next adventure.
  </p>

</section>

<section class="contact-section">

  <form action="backend/contact-form.php" method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email Address" required>

    <textarea name="message" placeholder="Your Message"></textarea>

    <button type="submit">Send Message</button>

  </form>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>