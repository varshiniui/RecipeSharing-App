<?php
session_start();
include 'config.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Search functionality
$search = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $search = "%" . $_GET['search'] . "%";
  $sql = "SELECT * FROM recipes WHERE user_id = ? AND title LIKE ? ORDER BY added_date DESC";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("is", $user_id, $search);
} else {
  $sql = "SELECT * FROM recipes WHERE user_id = ? ORDER BY added_date DESC";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🍽️ MyRecipeBook</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff2f8, #dff9ff);
      color: #333;
      min-height: 100vh;
      overflow-x: hidden;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.3rem 3rem;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px rgba(255, 150, 180, 0.25);
      position: sticky;
      top: 0;
      z-index: 10;
      border-bottom: 2px solid rgba(255, 200, 220, 0.3);
    }

    h1 {
      font-weight: 600;
      font-size: 1.6rem;
      color: #333;
      letter-spacing: 0.5px;
    }

    .actions {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

   .actions a {
  text-decoration: none;
  padding: 0.6rem 1.2rem;
  border-radius: 12px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  color: white;
}

/* 🌸 Add Recipe Button */
.actions a[href="add_recipe.php"] {
  background: linear-gradient(90deg, #ff9ac9, #ffb6da);
  box-shadow: 0 4px 10px rgba(255, 150, 200, 0.3);
}
.actions a[href="add_recipe.php"]:hover {
  transform: scale(1.07);
  box-shadow: 0 6px 14px rgba(255, 130, 180, 0.5);
}

/* 💜 Logout Button */
.actions a[href="logout.php"] {
  background: linear-gradient(90deg, #a1c4fd, #c2e9fb);
  box-shadow: 0 4px 10px rgba(150, 180, 255, 0.3);
}
.actions a[href="logout.php"]:hover {
  transform: scale(1.07);
  box-shadow: 0 6px 14px rgba(120, 160, 250, 0.5);
}


    .search-bar {
      position: relative;
    }

    .search-bar input {
      padding: 0.6rem 2.5rem 0.6rem 2.5rem;
      border-radius: 30px;
      border: 1px solid #ccc;
      font-size: 1rem;
      width: 260px;
      transition: 0.3s;
      background-color: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .search-bar input:focus {
      outline: none;
      border-color: #ff8ba7;
      box-shadow: 0 0 10px rgba(255, 130, 160, 0.4);
    }

    .search-bar button {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      font-size: 1.1rem;
      color: #888;
      cursor: pointer;
    }

    .home-btn {
      text-decoration: none;
      background: linear-gradient(90deg, #a2e6ff, #72c5f5);
      color: white;
      padding: 0.6rem 1rem;
      border-radius: 12px;
      font-weight: 600;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(100, 180, 250, 0.3);
    }

    .home-btn:hover {
      transform: scale(1.07);
      box-shadow: 0 6px 14px rgba(80, 160, 230, 0.5);
    }

    .recipes {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
      padding: 3rem;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 22px;
      box-shadow: 0 6px 20px rgba(255, 140, 160, 0.2);
      overflow: hidden;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      max-width: 350px;
      margin: 0 auto;
      border: 1px solid rgba(255, 180, 210, 0.2);
    }

    .card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 10px 30px rgba(255, 130, 160, 0.3);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      background: #fff0f6;
      border-bottom: 1px solid #eee;
    }

    .card-content {
      padding: 1rem 1.3rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .card h3 {
      font-size: 1.2rem;
      color: #ff5e84;
      margin-bottom: 0.4rem;
    }

    .card p {
      font-size: 0.95rem;
      color: #444;
    }

    .timestamp {
      font-size: 0.85rem;
      color: #777;
      margin-top: 0.6rem;
      display: flex;
      align-items: center;
      gap: 4px;
      font-weight: 500;
    }

    .buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 0.8rem;
    }

    .btn {
      text-decoration: none;
      padding: 0.4rem 0.8rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      transition: 0.3s;
      text-align: center;
    }

    .view-btn {
      background: linear-gradient(90deg, #9ad0f5, #63b3ed);
      color: white;
      box-shadow: 0 3px 6px rgba(100, 180, 240, 0.3);
    }

    .edit-btn {
      background: linear-gradient(90deg, #ff9eb8, #ffb6c9);
      color: white;
      box-shadow: 0 3px 6px rgba(255, 150, 180, 0.3);
    }

    .delete-btn {
      background: linear-gradient(90deg, #ff6b6b, #ff8787);
      color: white;
      box-shadow: 0 3px 6px rgba(255, 110, 110, 0.3);
    }

    .no-recipes {
      text-align: center;
      color: #666;
      font-size: 1.1rem;
      padding: 4rem 0;
    }

  </style>
</head>
<body>

  <header>
    <h1>🍓 MyRecipeBook</h1>
    <div class="actions">
      <div class="search-bar">
        <form method="GET" action="">
          <button type="submit">🔍</button>
          <input type="text" name="search" placeholder="Search recipes..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        </form>
      </div>
      <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
        <a href="index.php" class="home-btn">🏠 Home</a>
      <?php endif; ?>
      <a href="add_recipe.php">+ Add Recipe</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <section class="recipes">
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $imagePath = !empty($row['image_path']) ? $row['image_path'] : 'uploads/default.jpg';
        if (!file_exists($imagePath)) $imagePath = 'uploads/default.jpg';

        $addedDate = isset($row['added_date']) ? date('M d, Y h:i A', strtotime($row['added_date'])) : 'Unknown';
        $prepTime = !empty($row['prep_time']) ? $row['prep_time'] : 'N/A';
        $recipeId = $row['id'];

        echo "
        <div class='card'>
          <img src='{$imagePath}' alt='Recipe Image'>
          <div class='card-content'>
            <h3>{$row['title']}</h3>
            <p><strong>Prep Time:</strong> {$prepTime}</p>
            <div class='buttons'>
              <a href='view_recipe.php?id={$recipeId}' class='btn view-btn'>View</a>
              <a href='edit_recipe.php?id={$recipeId}' class='btn edit-btn'>Edit</a>
              <a href='delete_recipe.php?id={$recipeId}' class='btn delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
            </div>
            <div class='timestamp'>🕒 Added on {$addedDate}</div>
          </div>
        </div>";
      }
    } else {
      echo "<div class='no-recipes'>No recipes found 🍳<br>Try adding something tasty!</div>";
    }
    ?>
  </section>

</body>
</html>
