<?php
session_start();
include "config.php"; // Database connection

// Fetch all teachers
$sql = "SELECT * FROM teachers ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Manage Teachers</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
      body {
         font-family: Arial, sans-serif;
         background-color: #f4f4f4;
         margin: 0;
         padding: 0;
      }

      .header {
         background: #2c3e50;
         padding: 20px;
         text-align: center;
         color: white;
      }

      .header .logo {
         font-size: 24px;
         font-weight: bold;
         color: white;
         text-decoration: none;
      }

      .header .btn {
         background: #e74c3c;
         padding: 10px 15px;
         color: white;
         text-decoration: none;
         border-radius: 5px;
         font-weight: bold;
      }

      .admin-teachers {
         width: 80%;
         margin: 30px auto;
         background: white;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      }

      .heading {
         text-align: center;
         font-size: 24px;
         margin-bottom: 20px;
         color: #2c3e50;
      }

      .btn {
         display: inline-block;
         background: #3498db;
         color: white;
         padding: 10px 15px;
         border-radius: 5px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
      }

      .btn:hover {
         background: #2980b9;
      }

      .btn-danger {
         background: #e74c3c;
      }

      .btn-danger:hover {
         background: #c0392b;
      }

      table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 20px;
      }

      table, th, td {
         border: 1px solid #ddd;
      }

      th, td {
         padding: 12px;
         text-align: center;
      }

      th {
         background: #34495e;
         color: white;
      }

      tr:nth-child(even) {
         background: #f9f9f9;
      }

      tr:hover {
         background: #ecf0f1;
      }

      img {
         border-radius: 50%;
         height: 50px;
         width: 50px;
         object-fit: cover;
      }

      @media (max-width: 768px) {
         .admin-teachers {
            width: 95%;
         }

         table {
            font-size: 14px;
         }

         .btn {
            padding: 8px 12px;
            font-size: 14px;
         }
      }
   </style>
</head>
<body>

<header class="header">
   <a href="admin_dashboard.php" class="logo">Admin Panel</a>
   <a href="logout.php" class="btn">Logout</a>
</header>  

<section class="admin-teachers">
   <h1 class="heading">Manage Teachers</h1>
   <a href="add_teacher.php" class="btn">Add New Teacher</a>

   <table>
      <tr>
         <th>ID</th>
         <th>Name</th>
         <th>Role</th>
         <th>Image</th>
         <th>Actions</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
         <td><?= $row['id'] ?></td>
         <td><?= htmlspecialchars($row['name']) ?></td>
         <td><?= htmlspecialchars($row['role']) ?></td>
         <td><img src="<?= $row['profile_img'] ?>" alt="Profile"></td>
         <td>
            <a href="edit_teacher.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
            <a href="delete_teacher.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
         </td>
      </tr>
      <?php endwhile; ?>
   </table>
</section>

</body>
</html>
