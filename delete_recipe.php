<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

if (isset($_GET['id'])) {
  $recipe_id = $_GET['id'];
  $user_id = $_SESSION['user_id'];

  $sql = "DELETE FROM recipes WHERE id = ? AND user_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $recipe_id, $user_id);

  if ($stmt->execute()) {
    header("Location: index.php?msg=deleted");
  } else {
    echo "Error deleting recipe.";
  }

  $stmt->close();
  $conn->close();
} else {
  header("Location: index.php");
}
?>
