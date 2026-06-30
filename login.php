<?php
session_start();
include 'db.php'; // ملف الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $query = "SELECT * FROM users WHERE email = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($user = $result->fetch_assoc()) {
    if ($password === $user['password']) { // إذا مشفّرة استعمل password_verify
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['first_name'];
      header("Location: FNRS.php"); // هنا تم التعديل ليتم التوجيه إلى Home
      exit();
    } else {
      echo "<p style='color: red; text-align:center;'>كلمة السر خاطئة</p>";
    }
  } else {
    echo "<p style='color: red; text-align:center;'>الإيميل غير موجود</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="lo.css">
</head>
<body>

  <form class="login-form" method="POST">
    <h2>تسجيل الدخول</h2>
    <input type="email" name="email" placeholder="الإيميل" required>
    <input type="password" name="password" placeholder="كلمة السر" required>
    <input type="submit" value="دخول">
  </form>

</body>
</html>
