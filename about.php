<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About Us</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>

      <form action="search.php" method="post" class="search-form">
         <input type="text" name="search_box" required placeholder="Search courses..." maxlength="100">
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
            <img src="<?php echo isset($_SESSION['profile_img']) ? $_SESSION['profile_img'] : 'images/default.jpg'; ?>" class="image" alt="Profile Image">
            <h3 class="name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
            <p class="role">Student</p>
            <a href="profile.php" class="btn">View Profile</a>
            <a href="logout.php" class="option-btn">Logout</a>  <!-- Ensure this is displayed -->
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
   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">
      <?php if(isset($_SESSION['user_id'])): ?>
         <img src="<?php echo isset($_SESSION['profile_img']) ? $_SESSION['profile_img'] : 'images/default.jpg'; ?>" class="image" alt="Profile Image">
         <h3 class="name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
         <p class="role">Student</p>
         <a href="profile.php" class="btn">View Profile</a>
         <a href="logout.php" class="option-btn">Logout</a>  <!-- Ensure logout button here too -->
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

<section class="about">
   <div class="row">
      <div class="image">
         <img src="images/about-img.svg" alt="About Image">
      </div>
      <div class="content">
         <h3>Why Choose Us?</h3>
         <p>At LEARN., we provide a comprehensive and interactive online learning experience 
            designed to help students master new skills. 
            Our platform offers expert-led courses, flexible learning schedules, 
            and certifications to boost your career prospects. Whether you're a beginner or looking to advance your knowledge, 
            we have the right course for you!</p>
         <a href="courses.php" class="inline-btn">Our Courses</a>
      </div>
   </div>
</section> 

<footer class="footer">
  <p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

<!-- Custom JS file link -->
<script src="js/script.js"></script>

</body>
</html>
