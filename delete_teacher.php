<?php
session_start();
include "config.php"; // Include database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Get the teacher's ID safely

    // Retrieve the teacher's profile image to delete from server
    $query = $conn->prepare("SELECT profile_img FROM teachers WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $query->bind_result($profile_img);
    $query->fetch();
    $query->close();

    // Delete teacher from database
    $sql = "DELETE FROM teachers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Remove profile image from server if it exists and is not the default image
        if ($profile_img != "images/default.jpg" && file_exists($profile_img)) {
            unlink($profile_img);
        }

        header("Location: admin_teachers.php?success=Teacher deleted successfully");
        exit;
    } else {
        echo "Error deleting teacher: " . $conn->error;
    }
}
?>
