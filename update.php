<?php
session_start();
include "config.php"; // Include database connection

if (isset($_SESSION['user_id'])) {
    // Fetch user details based on session ID
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Handle form submission
    if (isset($_POST['submit'])) {
        $name = $_POST['name'] ?? $user['name'];
        $email = $_POST['email'] ?? $user['email'];
        $old_pass = $_POST['old_pass'] ?? '';
        $new_pass = $_POST['new_pass'] ?? '';
        $c_pass = $_POST['c_pass'] ?? '';
        $image = $_FILES['image']['name'] ?? '';

        $errors = [];
        
        // Validate name and email
        if (empty($name) || empty($email)) {
            $errors[] = "Name and Email are required!";
        }

        // Check password change
        if (!empty($old_pass) && !empty($new_pass) && !empty($c_pass)) {
            if (password_verify($old_pass, $user['password'])) {
                if ($new_pass === $c_pass) {
                    // Encrypt new password
                    $new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                } else {
                    $errors[] = "New password and confirmation password do not match!";
                }
            } else {
                $errors[] = "Incorrect old password!";
            }
        }

        // Handle image upload
        if (!empty($image)) {
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_ext = pathinfo($image, PATHINFO_EXTENSION);
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($image_ext, $allowed_extensions)) {
                $image_name = 'profile_' . time() . '.' . $image_ext;
                $image_path = 'images/' . $image_name; // Store in images/ directory
                move_uploaded_file($image_tmp, $image_path);
            } else {
                $errors[] = "Invalid image format! Please upload JPG, JPEG, PNG, or GIF.";
            }
        } else {
            // Keep existing image if no new image uploaded
            $image_name = $user['profile_img'];
        }

        // If no errors, update the profile
        if (empty($errors)) {
            $query = "UPDATE users SET name = ?, email = ?, password = ?, profile_img = ? WHERE id = ?";
            $stmt = $conn->prepare($query);

            if (!empty($new_pass)) {
                $stmt->bind_param("ssssi", $name, $email, $new_pass, $image_name, $user_id);
            } else {
                $stmt->bind_param("ssssi", $name, $email, $user['password'], $image_name, $user_id);
            }

            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name; // Update session data
                $_SESSION['profile_img'] = $image_name; // Update profile image session data
                echo "<p style='color: green;'>Profile updated successfully!</p>";
            } else {
                echo "<p style='color: red;'>Failed to update profile!</p>";
            }
            $stmt->close();
        } else {
            // Display error messages
            foreach ($errors as $error) {
                echo "<p style='color: red;'>$error</p>";
            }
        }
    }
} else {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
   <section class="flex">
      <a href="home.php" class="logo">LEARN.</a>
      <form action="search.php" method="post" class="search-form">
         <input type="text" name="search_box" required placeholder="search courses..." maxlength="100">
         <button type="submit" class="fas fa-search"></button>
      </form>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>
   </section>
</header>

<div class="side-bar">
   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>
   <div class="profile">
      <img src="images/<?php echo $user['profile_img']; ?>" class="image" alt="Profile Image">
      <h3 class="name"><?php echo $user['name']; ?></h3>
      <p class="role">student</p>
      <a href="profile.php" class="btn">view profile</a>
   </div>

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>home</span></a>
      <a href="about.php"><i class="fas fa-question"></i><span>about</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="contact.php"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>
</div>

<section class="form-container">
   <form action="" method="post" enctype="multipart/form-data">
      <h3>Update Profile</h3>
      <p>Update Name</p>
      <input type="text" name="name" placeholder="Enter your name" value="<?php echo $user['name']; ?>" maxlength="50" class="box">
      <p>Update Email</p>
      <input type="email" name="email" placeholder="Enter your email" value="<?php echo $user['email']; ?>" maxlength="50" class="box">
      <p>Previous Password</p>
      <input type="password" name="old_pass" placeholder="Enter your old password" maxlength="20" class="box">
      <p>New Password</p>
      <input type="password" name="new_pass" placeholder="Enter your new password" maxlength="20" class="box">
      <p>Confirm Password</p>
      <input type="password" name="c_pass" placeholder="Confirm your new password" maxlength="20" class="box">
      <p>Update Picture</p>
      <input type="file" name="image" accept="image/*" class="box">
      <input type="submit" value="Update Profile" name="submit" class="btn">
   </form>
</section>

<footer class="footer">
   <p class="credit"> &copy; copyright  @ <?php echo date('Y'); ?> by <span> Learn Platform </span> </p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
