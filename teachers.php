<?php
session_start();
include "config.php"; // Include database connection

// Handle Search
$search_query = "";
if (isset($_POST['search_tutor'])) {
    $search_query = trim($_POST['search_box']);
    $sql = "SELECT * FROM teachers WHERE name LIKE '%$search_query%' OR role LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM teachers";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Teachers</title>
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
   <style>
      /* Add dark mode toggle styles */
      body.dark-mode {
         background-color: #2c3e50;
         color: white;
      }
      .side-bar.dark-mode {
         background-color: #34495e;
      }
   </style>
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>
      <form action="" method="post" class="search-form">
         <input type="text" name="search_box" placeholder="Search tutors..." value="<?= htmlspecialchars($search_query) ?>" required>
         <button type="submit" class="fas fa-search" name="search_tutor"></button>
      </form>
      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>
   </section>
</header>

<!-- Sidebar -->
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
      <a href="teachers.php" class="active"><i class="fas fa-chalkboard-user"></i><span>Teachers</span></a>
      <a href="contact.php"><i class="fas fa-headset"></i><span>Contact Us</span></a>
   </nav>
</div>

<!-- Main Content -->
<section class="teachers">
   <h1 class="heading">Expert Teachers</h1>
   <div class="box-container">
      <div class="box offer">
         <h3>Become a Tutor</h3>
         <p>Join our platform to teach and share knowledge.</p>
         <a href="register.php" class="inline-btn">Get Started</a>
      </div>

      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="box">
         <div class="tutor">
            <img src="<?= $row['profile_img'] ?>" alt="Profile">
            <div>
               <h3><?= htmlspecialchars($row['name']) ?></h3>
               <span><?= htmlspecialchars($row['role']) ?></span>
            </div>
         </div>
         <p>Total Playlists: <span><?= $row['playlists'] ?></span></p>
         <p>Total Videos: <span><?= $row['videos'] ?></span></p>
         <p>Total Likes: <span><?= $row['likes'] ?></span></p>
         <a href="teacher_profile.php?id=<?= $row['id'] ?>" class="inline-btn">View Profile</a>
      </div>
      <?php endwhile; ?>
   </div>
</section>

<footer class="footer">
   <p class="credit"> &copy; <?= date('Y'); ?> by <span> Learn Platform </span></p>
</footer>

<script src="js/script.js"></script>
<script>
   // Dark mode toggle functionality
   const toggleBtn = document.getElementById("toggle-btn");
   toggleBtn.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      document.querySelector(".side-bar").classList.toggle("dark-mode");
   });
</script>
</body>
</html>
