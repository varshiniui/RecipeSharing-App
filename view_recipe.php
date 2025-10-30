<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Get recipe ID from URL
if (!isset($_GET['id'])) {
  echo "Recipe not found!";
  exit();
}

$recipe_id = intval($_GET['id']);

// ✅ Fetch only the selected recipe
$sql = "SELECT * FROM recipes WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $recipe_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "No recipe found or access denied!";
  exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($row['title']) ?> | MyRecipeBook</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #F6D5F7 0%, #FBE9D7 100%);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      max-width: 600px;
      margin-top: 3rem;
      text-align: left;
    }

    h2 {
      color: #ff6f91;
      margin-bottom: 1rem;
      text-align: center;
    }

    p {
      color: #444;
      line-height: 1.6;
      font-size: 1rem;
      margin-bottom: 1rem;
    }

    .btn-container {
      text-align: center;
      margin-top: 2rem;
    }

    .btn {
      background: linear-gradient(90deg, #74EBD5, #ACB6E5);
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s ease;
      margin: 0 0.5rem;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .recipe-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 15px;
      margin-bottom: 1rem;
    }

    .info {
      font-size: 0.9rem;
      color: #777;
      text-align: center;
      margin-top: 0.8rem;
    }
  </style>
</head>
<body>

  <div class="container">
    <?php
      $imagePath = !empty($row['image_path']) ? $row['image_path'] : 'uploads/default.jpg';
      if (!file_exists($imagePath)) {
        $imagePath = 'uploads/default.jpg';
      }
    ?>
    <img src="<?= $imagePath ?>" alt="Recipe Image" class="recipe-image">

    <h2><?= htmlspecialchars($row['title']) ?></h2>

    <p><strong>Prep Time:</strong> <?= htmlspecialchars($row['prep_time']) ?> minutes</p>
    <p><strong>Ingredients:</strong><br><?= nl2br(htmlspecialchars($row['ingredients'])) ?></p>
    <p><strong>Instructions:</strong><br><?= nl2br(htmlspecialchars($row['instructions'])) ?></p>

    <div class="info">
      🕒 Added on <?= date('M d, Y h:i A', strtotime($row['added_date'])) ?>
    </div>

    <div class="btn-container">
      <a href="edit_recipe.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
      <a href="index.php" class="btn">Back</a>
    </div>
  </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
