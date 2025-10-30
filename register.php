<?php
session_start();
include('config.php');

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // check if email already exists
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $message = "Email already registered 💌";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "Account created successfully 🎉 <a href='login.php'>Login here</a>";
        } else {
            $message = "Something went wrong 😔 Please try again";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | MyRecipeBook 🍰</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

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

    .signup-box {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 25px;
      padding: 40px 50px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
      width: 420px;
      text-align: center;
      animation: floaty 3s ease-in-out infinite;
    }

    @keyframes floaty {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }

    h2 {
      font-size: 2rem;
      color: #444;
      margin-bottom: 1.2rem;
    }

    input {
      width: 100%;
      margin: 10px 0;
      padding: 12px;
      border-radius: 12px;
      border: 1px solid #ccc;
      background: rgba(255,255,255,0.8);
      font-size: 1rem;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: #a6c1ee;
      box-shadow: 0 0 8px #a6c1ee;
    }

    button {
      width: 100%;
      margin-top: 15px;
      padding: 12px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #a1c4fd, #fbc2eb);
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #ffb6c1, #a6c1ee);
    }

    .message {
      color: #ff4d6d;
      margin-top: 10px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .message a {
      color: #a86cf8;
      text-decoration: none;
      font-weight: 600;
    }

    p {
      font-size: 0.9rem;
      color: #666;
      margin-top: 20px;
    }

    a {
      color: #a86cf8;
      text-decoration: none;
      font-weight: 600;
    }

    a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .signup-box {
        width: 90%;
        padding: 30px;
      }
    }
  </style>
</head>

<body>
  <div class="signup-box">
    <h2>Create Account 🧁</h2>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Enter your name" required>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Create a password" required>
      <button type="submit">Sign Up</button>
    </form>

    <?php if ($message) echo "<div class='message'>$message</div>"; ?>

    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
