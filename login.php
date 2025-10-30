<?php
session_start();
include('config.php');

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Get user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php"); // redirect after login
            exit();
        } else {
            $message = "❌ Incorrect password!";
        }
    } else {
        $message = "❌ No user found with that email!";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | MyRecipeBook 🍰</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(270deg, #fbd3e9, #bbf0f3, #fbc2eb, #a6c1ee);
      background-size: 800% 800%;
      animation: gradientFlow 12s ease infinite;
    }
    @keyframes gradientFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .login-box {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 25px;
      padding: 40px 50px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      width: 400px;
      text-align: center;
    }
    input, button {
      width: 100%;
      margin: 10px 0;
      padding: 12px;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    button {
      background: linear-gradient(135deg, #a1c4fd, #fbc2eb);
      color: #fff;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover { transform: scale(1.05); }
    .message { color: #ff4d6d; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Welcome Back 🍪</h2>
   <form method="POST" action="">
  <input type="email" name="email" placeholder="Enter your email" required>
  <input type="password" name="password" placeholder="Enter your password" required>
  <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>

    <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    <p>Don’t have an account? <a href="register.php">Sign up</a></p>
  </div>
</body>
</html>
<?php ob_end_flush(); ?>
