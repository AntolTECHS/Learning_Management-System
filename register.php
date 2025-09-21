<?php
session_start();
include "config.php"; // Database connection

$error = ""; // Store error messages

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['pass'];
    $confirm_password = $_POST['c_pass'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // ✅ Check if email already exists before inserting
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $error = "Email already registered! <a href='login.php' style='color: blue;'>Login here</a>";
        } else {
            // Hash password securely
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Handle File Upload
            $target_dir = "uploads/";
            $profile_img = "uploads/default.jpg"; // Default profile image

            if (!empty($_FILES["profile"]["name"])) {
                $filename = basename($_FILES["profile"]["name"]);
                $target_file = $target_dir . $filename;

                // Check if file upload succeeds
                if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
                    $profile_img = $target_file;
                }
            }

            // Insert user into database
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, profile_img) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $profile_img);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['profile_img'] = $profile_img;
                header("Location: home.php");
                exit();
            } else {
                $error = "Registration failed! Please try again.";
            }

            $stmt->close();
        }
        $check_email->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>
   </section>
</header>    

<section class="form-container">
   <form action="register.php" method="post" enctype="multipart/form-data">
      <h3>Register Now</h3>

      <?php if (!empty($error)): ?>
         <p style="color: red;"><?= $error; ?></p>
      <?php endif; ?>

      <p>Your Name <span>*</span></p>
      <input type="text" name="name" placeholder="Enter your name" required class="box">

      <p>Your Email <span>*</span></p>
      <input type="email" name="email" placeholder="Enter your email" required class="box">

      <p>Your Password <span>*</span></p>
      <input type="password" name="pass" placeholder="Enter your password" required class="box">

      <p>Confirm Password <span>*</span></p>
      <input type="password" name="c_pass" placeholder="Confirm your password" required class="box">

      <p>Profile Picture</p>
      <input type="file" name="profile" accept="image/*" class="box">

      <input type="submit" name="submit" value="Register" class="btn">
      
      <!-- ✅ Login Link for existing users -->
      <p>Already have an account? <a href="login.php" style="color: blue;">Login here</a></p>

   </form>
</section>

<footer class="footer">
    <p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

</body>
</html>
