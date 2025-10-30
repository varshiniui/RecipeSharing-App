<?php
session_start();
include('config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$message = '';
$user_id = $_SESSION['user_id'];

// Fetch the recipe to edit
if (isset($_GET['id'])) {
  $recipe_id = intval($_GET['id']);
  $stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ? AND user_id = ?");
  $stmt->bind_param("ii", $recipe_id, $user_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $recipe = $result->fetch_assoc();
  $stmt->close();

  if (!$recipe) {
    $message = "❌ Recipe not found.";
  }
} else {
  header("Location: index.php");
  exit();
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST['title']);
  $ingredients = trim($_POST['ingredients']);
  $instructions = trim($_POST['instructions']);
  $prep_time = trim($_POST['prep_time']);
  $servings = trim($_POST['servings']);
  $image_path = $recipe['image_path'];

  if (!empty($_FILES['image']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowed_types)) {
      if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        if ($image_path && file_exists($image_path)) unlink($image_path);
        $image_path = $target_file;
      } else {
        $message = "❌ Error uploading image.";
      }
    } else {
      $message = "❌ Only JPG, JPEG, PNG, and GIF allowed.";
    }
  }

  $stmt = $conn->prepare("UPDATE recipes SET title=?, ingredients=?, instructions=?, prep_time=?, servings=?, image_path=? WHERE id=? AND user_id=?");
  $stmt->bind_param("ssssssii", $title, $ingredients, $instructions, $prep_time, $servings, $image_path, $recipe_id, $user_id);

  if ($stmt->execute()) {
    header("Location: index.php?updated=1");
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
  <title>Edit Recipe 🍳</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    * { box-sizing: border-box; }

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

    .preview-img {
      display: block;
      max-width: 100%;
      border-radius: 10px;
      margin-top: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>📝 Edit Recipe</h2>

    <?php if ($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (!empty($recipe)): ?>
    <form method="POST" enctype="multipart/form-data">
      <label for="title">Recipe Title</label>
      <input type="text" name="title" id="title" value="<?= htmlspecialchars($recipe['title']) ?>" required>

      <label for="prep_time">Preparation Time</label>
      <input type="text" name="prep_time" id="prep_time" value="<?= htmlspecialchars($recipe['prep_time']) ?>" required>

      <label for="servings">Servings</label>
      <input type="number" name="servings" id="servings" value="<?= htmlspecialchars($recipe['servings']) ?>" required>

      <label for="ingredients">Ingredients</label>
      <textarea name="ingredients" id="ingredients" required><?= htmlspecialchars($recipe['ingredients']) ?></textarea>

      <label for="instructions">Instructions</label>
      <textarea name="instructions" id="instructions" required><?= htmlspecialchars($recipe['instructions']) ?></textarea>

      <?php if (!empty($recipe['image_path'])): ?>
        <label>Current Image:</label>
        <img src="<?= htmlspecialchars($recipe['image_path']) ?>" alt="Recipe Image" class="preview-img">
      <?php endif; ?>

      <label for="image">Upload New Image (optional)</label>
      <input type="file" name="image" id="image" accept="image/*">

      <button type="submit">💾 Update Recipe</button>
    </form>
    <?php endif; ?>

    <a href="index.php" class="back">← Back to My Recipes</a>
  </div>
</body>
</html>
