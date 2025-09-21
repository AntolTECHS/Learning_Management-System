<?php
session_start();
include "config.php"; // Include database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>

      <form action="home.php" method="GET" class="search-form">
         <input type="text" name="search_box" placeholder="Search courses..." required>
         <button type="submit" class="fas fa-search"></button>
      </form>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>
   </section>
</header>

<!-- Side Navigation Bar -->
<div class="side-bar">
   <div id="close-btn">
      <i class="fas fa-times"></i>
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

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>Home</span></a>
      <a href="about.php"><i class="fas fa-question"></i><span>About</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>Courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>Teachers</span></a>
      <a href="contact.php"><i class="fas fa-headset"></i><span>Contact Us</span></a>
   </nav>
</div>

<section class="home-grid">
   <h1 class="heading">Quick Options</h1>
   <div class="box-container">
      <div class="box">
         <h3 class="title">Likes and Comments</h3>
         <p class="likes">Total Likes: <span>25</span></p>
         <a href="#" class="inline-btn">View Likes</a>
         <p class="likes">Total Comments: <span>12</span></p>
         <a href="#" class="inline-btn">View Comments</a>
         <p class="likes">Saved Playlists: <span>4</span></p>
         <a href="#" class="inline-btn">View Playlists</a>
      </div>

      <div class="box">
         <h3 class="title">Top Categories</h3>
         <div class="flex">
            <a href="#"><i class="fas fa-code"></i><span>Development</span></a>
            <a href="#"><i class="fas fa-chart-simple"></i><span>Business</span></a>
            <a href="#"><i class="fas fa-pen"></i><span>Design</span></a>
            <a href="#"><i class="fas fa-chart-line"></i><span>Marketing</span></a>
         </div>
      </div>
   </div>
</section>

<section class="courses">
   <h1 class="heading">Our Courses</h1>

   <div class="box-container">
      <?php
      $search = isset($_GET['search_box']) ? $_GET['search_box'] : '';

      if ($search) {
          $query = "SELECT * FROM courses WHERE title LIKE ?";
          $stmt = $conn->prepare($query);
          $search_param = "%" . $search . "%";
          $stmt->bind_param("s", $search_param);
      } else {
          $query = "SELECT * FROM courses";
          $stmt = $conn->prepare($query);
      }

      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo '
              <div class="box">
                 <div class="thumb">
                    <img src="'.$row["image"].'" alt="Course Image">
                    <span>'.$row["videos_count"].' Videos</span>
                 </div>
                 <h3 class="title">'.$row["title"].'</h3>
                 <a href="playlist.php?id='.$row["id"].'" class="inline-btn">View Playlist</a>
              </div>';
          }
      } else {
          echo "<p style='color: red;'>No courses found!</p>";
      }
      $stmt->close();
      ?>
   </div>

   <div class="more-btn">
      <a href="courses.php" class="inline-option-btn">View All Courses</a>
   </div>
</section>

<footer class="footer">
   <p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
