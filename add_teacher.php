<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $playlists = $_POST['playlists'];
    $videos = $_POST['videos'];
    $likes = $_POST['likes'];

    // Handle Image Upload
    $target_dir = "images/";
    $profile_img = $target_dir . basename($_FILES["profile_img"]["name"]);
    move_uploaded_file($_FILES["profile_img"]["tmp_name"], $profile_img);

    $sql = "INSERT INTO teachers (name, role, profile_img, playlists, videos, likes) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiii", $name, $role, $profile_img, $playlists, $videos, $likes);
    $stmt->execute();

    header("Location: admin_teachers.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Teacher</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
      * {
         box-sizing: border-box;
         margin: 0;
         padding: 0;
      }

      body {
         font-family: Arial, sans-serif;
         background-color: #f4f4f4;
         display: flex;
         justify-content: center;
         align-items: center;
         min-height: 100vh;
         padding: 20px;
      }

      .container {
         background: white;
         padding: 20px;
         width: 100%;
         max-width: 400px;
         border-radius: 8px;
         box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
         text-align: center;
      }

      h2 {
         margin-bottom: 20px;
         color: #2c3e50;
      }

      label {
         display: block;
         text-align: left;
         font-weight: bold;
         margin-top: 10px;
      }

      input {
         width: 100%;
         padding: 10px;
         margin-top: 5px;
         border: 1px solid #ddd;
         border-radius: 5px;
         box-sizing: border-box;
      }

      input[type="file"] {
         border: none;
      }

      .btn {
         background: #3498db;
         color: white;
         border: none;
         padding: 10px 15px;
         border-radius: 5px;
         cursor: pointer;
         font-weight: bold;
         width: 100%;
         margin-top: 15px;
         transition: 0.3s;
      }

      .btn:hover {
         background: #2980b9;
      }

      .btn-back {
         display: block;
         margin-top: 10px;
         color: #2c3e50;
         text-decoration: none;
         font-weight: bold;
      }

      .btn-back:hover {
         text-decoration: underline;
      }

      .preview {
         margin-top: 10px;
         width: 100px;
         height: 100px;
         border-radius: 50%;
         object-fit: cover;
         display: none;
      }

      @media (max-width: 480px) {
         .container {
            width: 90%;
         }
      }
   </style>
</head>
<body>

<div class="container">
   <h2>Add New Teacher</h2>
   <form action="" method="post" enctype="multipart/form-data">
      <label>Name:</label>
      <input type="text" name="name" required>

      <label>Role:</label>
      <input type="text" name="role" required>

      <label>Playlists:</label>
      <input type="number" name="playlists" required>

      <label>Videos:</label>
      <input type="number" name="videos" required>

      <label>Likes:</label>
      <input type="number" name="likes" required>

      <label>Profile Image:</label>
      <input type="file" name="profile_img" required accept="image/*" onchange="previewImage(event)">

      <img id="preview" class="preview" alt="Profile Preview">

      <button type="submit" class="btn">Add Teacher</button>
      <a href="admin_teachers.php" class="btn-back">Back to Teachers</a>
   </form>
</div>

<script>
   function previewImage(event) {
      var preview = document.getElementById('preview');
      var file = event.target.files[0];

      if (file) {
         var reader = new FileReader();
         reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = "block";
         }
         reader.readAsDataURL(file);
      }
   }
</script>

</body>
</html>
