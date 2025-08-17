<?php
session_start();
include 'database.php';

$name = $contact = $email = $password = "";
$name_err = $contact_err = $email_err = $password_err = $general_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty(trim($_POST["name"]))) $name_err = "Name is required.";
  else $name = trim($_POST["name"]);
  if (empty(trim($_POST["contact"]))) $contact_err = "Contact is required.";
  else $contact = trim($_POST["contact"]);
  if (empty(trim($_POST["email"]))) $email_err = "Email is required.";
  else if (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) $email_err = "Invalid email format.";
  else $email = trim($_POST["email"]);
  if (empty(trim($_POST["password"]))) $password_err = "Password is required.";
  else if (strlen(trim($_POST["password"])) < 6) $password_err = "Password must be at least 6 characters.";
  else $password = trim($_POST["password"]);
  if (empty($name_err) && empty($contact_err) && empty($email_err) && empty($password_err)) {
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
      $email_err = "Email already registered.";
    } else {
      $sql_insert = "INSERT INTO users (name, contact, email, password) VALUES (?, ?, ?, ?)";
      $stmt_insert = $conn->prepare($sql_insert);
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $stmt_insert->bind_param("ssss", $name, $contact, $email, $hashed_password);
      if ($stmt_insert->execute()) {
        header("Location: login.php");
        exit();
      } else {
        $general_err = "Registration failed!";
      }
    }
    $stmt->close();
  }
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register - Hotel Camellia</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      background: linear-gradient(120deg, #6c40bf 10%, #f6ac0f 100%);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-box {
      background: #fff;
      padding: 2.5rem 2rem;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(108,64,191,0.17);
      width: 380px;
      text-align: center;
    }
    .register-box h2 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 1.2rem;
      color: #6c40bf;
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
      border-color: #6c40bf;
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
      background: linear-gradient(90deg, #6c40bf, #f6ac0f 80%);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1.1rem;
      cursor: pointer;
      margin-top: 10px;
      letter-spacing: 1px;
      box-shadow: 0 2px 8px rgba(108,64,191,0.1);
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
      color: #f6ac0f;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }
    .switch-link a:hover {
      color: #6c40bf;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2>Register</h2>
    <?php if (!empty($general_err)) echo '<div class="error">'.$general_err.'</div>'; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
      <div class="input-group">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" autocomplete="off" />
        <div class="error"><?php echo $name_err; ?></div>
      </div>
      <div class="input-group">
        <label>Contact:</label>
        <input type="text" name="contact" value="<?php echo htmlspecialchars($contact); ?>" autocomplete="off" />
        <div class="error"><?php echo $contact_err; ?></div>
      </div>
      <div class="input-group">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" autocomplete="off" />
        <div class="error"><?php echo $email_err; ?></div>
      </div>
      <div class="input-group">
        <label>Password:</label>
        <input type="password" name="password" autocomplete="off" />
        <div class="error"><?php echo $password_err; ?></div>
      </div>
      <button type="submit" class="btn">Register</button>
    </form>
    <div class="switch-link">
      Already registered? <a href="login.php">Login here</a>
    </div>
  </div>
</body>
</html>
