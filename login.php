<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school_db");

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect logged-in users
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

$error = "";

// Process login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['pass'];

    // Use prepared statement for security
    $stmt = $conn->prepare("SELECT id, name, password, profile_img FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password, $profile_img);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['profile_img'] = !empty($profile_img) ? $profile_img : "uploads/default.jpg";

            header("Location: home.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with this email.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>
   </section>
</header>    

<section class="form-container">
   <form action="login.php" method="post">
      <h3>Login Now</h3>

      <?php if (!empty($error)): ?>
         <p style="color: red;"><?= htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <p>Your Email <span>*</span></p>
      <input type="email" name="email" placeholder="Enter your email" required class="box">

      <p>Your Password <span>*</span></p>
      <input type="password" name="pass" placeholder="Enter your password" required class="box">

      <input type="submit" value="Login" class="btn">

      <p>Don't have an account?</p>
      <a href="register.php" class="option-btn">Register Now</a>
   </form>
</section>

<footer class="footer">
    <p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

</body>
</html>
