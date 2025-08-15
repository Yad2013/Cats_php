<?php
session_start();

// =======================
// Hardcoded login credentials
// =======================
$valid_email = "user@example.com";
$valid_password = "mypassword";

// =======================
// Handle logout
// =======================
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// =======================
// Handle login form submission
// =======================
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = "Cat Lover";
    } else {
        $error = "Invalid email or password.";
    }
}

// =======================
// Handle image path
// =======================
$image_path = "images.jpg";
if (!file_exists($image_path)) {
    // Use placeholder if the image is missing
    $image_path = "images.jpg";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cats</title>
<style>
  .image {
    transition: transform 0.6s;
    cursor: pointer;
  }
  #toggle:checked + label img {
    transform: rotate(180deg);
  }
  #toggle {
    display: none;
  }
  p { color: red; }
  form { margin-bottom: 20px; }
</style>
</head>
<body>

<?php if (!isset($_SESSION['user_email'])): ?>
  <h2>Login</h2>
  <?php if (!empty($error)): ?>
    <p><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>
  <form method="post">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
  </form>
<?php else: ?>
  <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
  <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
  <a href="?logout=1">Logout</a>

  <hr>

  <h1>Cats</h1>
  <p>Cats are animals</p>
  <input type="checkbox" id="toggle">
  <label for="toggle">
    <img src="<?php echo htmlspecialchars($image_path); ?>" class="image" alt="Cat">
  </label>
<?php endif; ?>

</body>
</html>
