
<?php
  include('db.php'); // Database connection

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Insert contact message into database
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $message = $_POST['message'];

    $query = "INSERT INTO contact_messages (first_name, last_name, email, mobile, message) 
              VALUES ('$firstName', '$lastName', '$email', '$mobile', '$message')";
    
    if (mysqli_query($conn, $query)) {
      echo "Message sent successfully!";
    } else {
      echo "Error: " . mysqli_error($conn);
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FNRS ART - Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<img src="logo.jpg" class="logo" />
    <nav class="navbar">
        <a href="FNRS.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="contact.php" class="active">Contact</a>
        <?php if (isset($user_name)): ?>
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
           <?php if (isset($user_name)): ?>
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<div class="contact">
  <form action="contact.php" method="POST">
    <h1>Contact Us</h1>
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="mobile" placeholder="Mobile" required>
    <h4>Type your Message Here . . .</h4>
    <textarea name="message" required></textarea>
    <input type="submit" value="Send" id="button">
  </form>
</div>

</body>
</html>
