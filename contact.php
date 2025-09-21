<?php
session_start();
include "config.php"; // Include database connection

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $message = trim($_POST['msg']);

    // Prepare and execute the insert query
    $stmt = $conn->prepare("INSERT INTO messages (name, email, number, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $number, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Failed to send message. Please try again.');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>
      <form action="search.php" method="post" class="search-form">
         <input type="text" name="search_box" required placeholder="Search courses...">
         <button type="submit" class="fas fa-search"></button>
      </form>
      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>
      <div class="profile">
         <?php if(isset($_SESSION['user_id'])): ?>
            <img src="<?php echo $_SESSION['profile_img']; ?>" class="image" alt="Profile Image">
            <h3 class="name"><?php echo $_SESSION['user_name']; ?></h3>
            <p class="role">Student</p>
            <a href="profile.php" class="btn">View Profile</a>
            <a href="logout.php" class="option-btn">Logout</a>
         <?php else: ?>
            <img src="images/default.jpg" class="image" alt="Default Profile">
            <h3 class="name">Guest</h3>
            <p class="role">Visitor</p>
            <div class="flex-btn">
               <a href="login.php" class="option-btn">Login</a>
               <a href="register.php" class="option-btn">Register</a>
            </div>
         <?php endif; ?>
      </div>
   </section>
</header>   

<div class="side-bar">
   <div id="close-btn"><i class="fas fa-times"></i></div>
   <div class="profile">
      <?php if(isset($_SESSION['user_id'])): ?>
         <img src="<?php echo $_SESSION['profile_img']; ?>" class="image" alt="Profile Image">
         <h3 class="name"><?php echo $_SESSION['user_name']; ?></h3>
         <p class="role">Student</p>
         <a href="profile.php" class="btn">View Profile</a>
         <a href="logout.php" class="option-btn">Logout</a>
      <?php else: ?>
         <img src="images/default.jpg" class="image" alt="Default Profile">
         <h3 class="name">Guest</h3>
         <p class="role">Visitor</p>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">Login</a>
            <a href="register.php" class="option-btn">Register</a>
         </div>
      <?php endif; ?>
   </div>
   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>Home</span></a>
      <a href="about.php"><i class="fas fa-question"></i><span>About</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>Courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>Teachers</span></a>
      <a href="contact.php"><i class="fas fa-headset"></i><span>Contact Us</span></a>
   </nav>
</div>

<section class="contact">
   <div class="row">
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>
      <form action="" method="post">
         <h3>Get in Touch</h3>
         <input type="text" name="name" placeholder="Enter your name" required class="box">
         <input type="email" name="email" placeholder="Enter your email" required class="box">
         <input type="number" name="number" placeholder="Enter your number" required class="box">
         <textarea name="msg" class="box" placeholder="Enter your message" required></textarea>
         <input type="submit" value="Send Message" class="inline-btn" name="submit">
      </form>
   </div>
</section>

<footer class="footer">
<p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
