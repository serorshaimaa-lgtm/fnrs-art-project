<?php
  include('db.php'); // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FNRS ART - About</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body>

  <header>
    <img src="logo.jpg" class="logo" />
    <nav class="navbar">
      <a href="FNRS.php">Home</a>
      <a href="shop.php">Shop</a>
      <a href="about.php" class="active">About</a>
      <a href="contact.php">Contact</a>
     <?php if (isset($user_name)): ?>
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
  </header>

  <section class="about-us">
    <div class="about">
      <div class="text">
        <h2>About Us</h2>
        <p>Shaimaa Seror is an artist from Saudi Arabia...</p>
        <p>At FNRS Art Gallery, we believe art should be as exclusive as the collectors who seek it. We specialize in curating and offering a highly selective collection of original, exclusive paintings — each handpicked for its rarity, quality, and significance. Our works are not available to the general public.

We do not offer user registration or online purchasing. Instead, interested collectors must contact us directly via email. Each inquiry is carefully evaluated to ensure our pieces find their way to true collectors who understand and value fine art.</p>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
