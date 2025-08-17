<?php
session_start();
include 'database.php';

$username = $password = "";
$username_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty(trim($_POST["username"]))) $username_err = "Enter your name.";
  else $username = trim($_POST["username"]);
  if (empty(trim($_POST["password"]))) $password_err = "Enter your password.";
  else $password = trim($_POST["password"]);
  if (empty($username_err) && empty($password_err)) {
    $sql = "SELECT id, name, password FROM users WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    if ($stmt->execute()) {
      $stmt->store_result();
      if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        if ($stmt->fetch()) {
          if (password_verify($password, $hashed_password)) {
            $_SESSION["loggedin"] = true;
            $_SESSION["id"] = $id;
            $_SESSION["name"] = $name;
            header("Location: index.php");
            exit();
          } else { $login_err = "Invalid password."; }
        }
      } else { $login_err = "No account found with that name."; }
    } else { $login_err = "Login error!"; }
    $stmt->close();
  }
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Hotel Camellia</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      background: linear-gradient(120deg, #f6ac0f 10%, #0f1a2c 100%);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      background: #fff;
      padding: 2.5rem 2rem;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(15,26,44,0.15);
      width: 350px;
      text-align: center;
    }
    .login-box h2 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 1.2rem;
      color: #0f1a2c;
      letter-spacing: 1px;
    }
    .input-group {
      text-align: left;
      margin-bottom: 1rem;
    }
    label {
      font-weight: 600;
      color: #64748b;
      margin-bottom: 5px;
      display: block;
    }
    input {
      width: 100%;
      padding: 0.7rem;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
      margin-bottom: 4px;
      transition: border 0.3s;
    }
    input:focus {
      border-color: #f6ac0f;
      outline: none;
    }
    .error {
      color: #e63946;
      font-size: 0.95em;
      margin-bottom: 6px;
      text-align: left;
    }
    .btn {
      width: 100%;
      padding: 0.8rem;
      background: linear-gradient(90deg, #f6ac0f, #ffcc80);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1.1rem;
      cursor: pointer;
      margin-top: 10px;
      letter-spacing: 1px;
      box-shadow: 0 2px 8px rgba(246,172,15,0.12);
      transition: background 0.3s;
    }
    .btn:hover {
      background: #0f1a2c;
    }
    .switch-link {
      margin-top: 16px;
      font-size: 1rem;
    }
    .switch-link a {
      color: #6c40bf;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s;
    }
    .switch-link a:hover {
      color: #f6ac0f;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <?php if (!empty($login_err)) echo '<div class="error">'.$login_err.'</div>'; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
      <div class="input-group">
        <label>Name:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" autocomplete="off" />
        <div class="error"><?php echo $username_err; ?></div>
      </div>
      <div class="input-group">
        <label>Password:</label>
        <input type="password" name="password" autocomplete="off" />
        <div class="error"><?php echo $password_err; ?></div>
      </div>
      <button type="submit" class="btn">Login</button>
    </form>
    <div class="switch-link">
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </div>
</body>
</html>
