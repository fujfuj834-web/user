<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST["username"]);
  $email = trim($_POST["email"]);
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $email, $password);
  if ($stmt->execute()) {
    header("Location: login.php?signup=success");
  } else {
    echo "Error: " . $stmt->error;
  }
  $stmt->close();
}
?>
<form method="POST">
  <h2>Sign Up</h2>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Sign Up</button>
  <p>Already have an account? <a href="login.php">Login</a></p>
</form>