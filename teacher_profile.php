<?php
session_start();
include "config.php"; // Ensure database connection

// Check if the teacher ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid teacher ID.");
}

$teacher_id = intval($_GET['id']); // Ensure it's an integer
$sql = "SELECT * FROM teachers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
$stmt->close();

if (!$teacher) {
    die("Teacher not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?= htmlspecialchars($teacher['name']) ?>'s Profile</title>
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
   <style>
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         font-family: Arial, sans-serif;
      }
      body {
         background-color: #f4f4f4;
         height: 100vh;
         display: flex;
         justify-content: center;
         align-items: center;
         text-align: center;
      }

      .profile-container {
         position: absolute;
         top: 50%;
         left: 50%;
         transform: translate(-50%, -50%);
         width: 100%;
         max-width: 400px;
      }

      .profile-card {
         background: white;
         padding: 25px;
         border-radius: 12px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
         width: 100%;
         text-align: center;
      }

      .profile-card img {
         width: 130px;
         height: 130px;
         border-radius: 50%;
         object-fit: cover;
         border: 4px solid #3498db;
         margin-bottom: 15px;
      }

      .stats {
         display: flex;
         justify-content: center;
         gap: 15px;
         margin-top: 15px;
      }

      .stat-box {
         background: #3498db;
         color: white;
         padding: 10px 15px;
         border-radius: 8px;
         font-weight: bold;
         text-align: center;
         min-width: 100px;
         transition: 0.3s;
      }

      .stat-box:hover {
         background: #2980b9;
         cursor: pointer;
      }

      .back-btn {
         display: inline-block;
         margin-top: 20px;
         background: #e74c3c;
         color: white;
         padding: 12px 20px;
         border-radius: 8px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
         width: 100%;
         text-align: center;
      }

      .back-btn:hover {
         background: #c0392b;
      }

   </style>
</head>
<body>

<div class="profile-container">
   <div class="profile-card">
      <img src="<?= htmlspecialchars($teacher['profile_img']) ?>" alt="Profile">
      <h2><?= htmlspecialchars($teacher['name']) ?></h2>
      <p><strong>Role:</strong> <?= htmlspecialchars($teacher['role']) ?></p>

      <div class="stats">
         <div class="stat-box"><?= $teacher['playlists'] ?> Playlists</div>
         <div class="stat-box"><?= $teacher['videos'] ?> Videos</div>
         <div class="stat-box"><?= $teacher['likes'] ?> Likes</div>
      </div>
   </div>

   <a href="teachers.php" class="back-btn">Back to Teachers</a>
</div>

</body>
</html>
