<?php
  include('db.php'); // Database connection

  // Fetch products from database
  $query = "SELECT * FROM products";
  $result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FNRS ART - Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <img src="logo.jpg" class="logo" />
  <nav class="navbar">
    <a href="FNRS.php">Home</a>
    <a href="shop.php" class="active">Shop</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
   <?php if (isset($user_name)): ?>
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
  </nav>
</header>

<div class="container">
  <?php while ($product = mysqli_fetch_assoc($result)) { ?>
    <div class="box">
      <!-- عرض الصورة -->
      <div class="box">
      <img src="<?= ltrim($product['image'], '/'); ?>" alt="Product Image">

  <p>Title: <?= $product['title']; ?></p>
  <p>Description: <?= $product['description']; ?></p>
  Size: <?= isset($product['size']) ? $product['size'] : 'N/A'; ?><br>
  Since: <?= isset($product['created_at']) ? $product['created_at'] : 'Unknown'; ?><br>
  <div class="price"><?= $product['price']; ?> SAR</div>
  <button>Add to cart</button>
</div>


    </div>
  <?php } ?>
</div>

</body>
</html>
