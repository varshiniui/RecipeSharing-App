<?php
session_start();
include('config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST['title']);
  $ingredients = trim($_POST['ingredients']);
  $instructions = trim($_POST['instructions']);
  $prep_time = trim($_POST['prep_time']);
  $servings = trim($_POST['servings']);
  $user_id = $_SESSION['user_id'];

  // Handle image upload
  $image_path = '';
  if (!empty($_FILES['image']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowed_types)) {
      if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
      } else {
        $message = "❌ Error uploading image.";
      }
    } else {
      $message = "❌ Only JPG, JPEG, PNG, and GIF allowed.";
    }
  }

  // Insert into database
  $stmt = $conn->prepare("INSERT INTO recipes (user_id, title, ingredients, instructions, prep_time, servings, image_path, added_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
  $stmt->bind_param("issssss", $user_id, $title, $ingredients, $instructions, $prep_time, $servings, $image_path);

  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  } else {
    $message = "Error: " . $stmt->error;
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Recipe 🍳</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(270deg, #fbd3e9, #bbf0f3, #fbc2eb, #a6c1ee);
      background-size: 800% 800%;
      animation: gradientFlow 12s ease infinite;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 40px;
    }

    @keyframes gradientFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      padding: 35px 45px;
      width: 100%;
      max-width: 550px;
      transition: 0.3s ease;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 1.8em;
      background: linear-gradient(135deg, #a1c4fd, #fbc2eb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: 600;
      color: #444;
      font-size: 0.95em;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"] {
      padding: 10px 14px;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 1rem;
      transition: 0.3s;
    }

    input:focus,
    textarea:focus {
      outline: none;
      border-color: #a6c1ee;
      box-shadow: 0 0 6px #a6c1ee;
    }

    textarea {
      resize: vertical;
      min-height: 90px;
    }

    button {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 12px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
      margin-top: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    button:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #2575fc, #6a11cb);
    }

    .back {
      display: inline-block;
      text-decoration: none;
      color: #444;
      font-weight: 600;
      margin-top: 18px;
      text-align: center;
      transition: 0.3s;
    }

    .back:hover {
      color: #2575fc;
    }

    .message {
      text-align: center;
      color: red;
      font-weight: 600;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>🍰 Add New Recipe</h2>
    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <label for="title">Recipe Title</label>
      <input type="text" name="title" id="title" required placeholder="E.g. Chocolate Pancakes 🍫">

      <label for="prep_time">Preparation Time</label>
      <input type="text" name="prep_time" id="prep_time" placeholder="E.g. 20 mins" required>

      <label for="servings">Servings</label>
      <input type="number" name="servings" id="servings" placeholder="E.g. 4" required>

      <label for="ingredients">Ingredients</label>
      <textarea name="ingredients" id="ingredients" placeholder="List all ingredients..." required></textarea>

      <label for="instructions">Instructions</label>
      <textarea name="instructions" id="instructions" placeholder="Step-by-step instructions..." required></textarea>

      <label for="image">Upload Image</label>
      <input type="file" name="image" id="image" accept="image/*">

      <button type="submit">✨ Add Recipe</button>
    </form>

    <a href="index.php" class="back">← Back to My Recipes</a>
  </div>
</body>
</html>
