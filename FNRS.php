<?php
session_start(); // التحقق من الجلسة في كل صفحة
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FNRS ART</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
</head>
<body>

<header>
<img src="logo.jpg" class="logo" />
    <nav class="navbar">
        <a href="FNRS.php" class="active">Home</a>
        <a href="shop.php">Shop</a>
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

<div class="search" id="search">
  <form action="" class="search__form">
     <i class="ri-search-line search__icon"></i>
     <input type="search" placeholder="What are you looking for?" class="search__input">
  </form>
</div>

<!-- Main content of the page -->
<div class="text-box">
  <h1>FNRS ART</h1>
  <p>Explore your personalized feed to discover the newest artworks and the latest trends.</p>
  <a href="shop.php"><button>Shop Now</button></a>
</div>

<script src="FNRS.js"></script>
</body>
</html>
