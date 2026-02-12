<?php
require_once "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = trim($_POST["firstname"] ?? "");
    $lastname  = trim($_POST["lastname"] ?? "");
    $birthdate = trim($_POST["birthdate"] ?? "");
    $username  = trim($_POST["username"] ?? "");
    $password  = $_POST["password"] ?? "";
    $role      = trim($_POST["role"] ?? "encoder");

    if ($firstname === "" || $lastname === "" || $username === "" || $password === "") {
        $error = "Please fill in all required fields.";
    } elseif (!in_array($role, ["admin", "encoder"], true)) {
        $error = "Invalid role selected.";
    } else {
        // check username uniqueness
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists. Please choose another.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $birthdate_db = ($birthdate === "") ? null : $birthdate;

            $stmt2 = $mysqli->prepare("
                INSERT INTO users (firstname, lastname, birthdate, username, password, role)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt2->bind_param("ssssss", $firstname, $lastname, $birthdate_db, $username, $hash, $role);

            if ($stmt2->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed: " . $mysqli->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; }
    .card { border: 1px solid #ccc; padding: 18px; border-radius: 8px; }
    label { display:block; margin-top: 10px; }
    input, select { width: 100%; padding: 10px; margin-top: 6px; }
    button { margin-top: 14px; padding: 10px 14px; cursor: pointer; }
    .msg-error { color: #b00020; margin-top: 10px; }
    .msg-success { color: #0a7a0a; margin-top: 10px; }
    .row { display:flex; gap:10px; }
    .row > div { flex:1; }
    .links { margin-top: 12px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Register</h2>

    <?php if ($error): ?><div class="msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="msg-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST">
      <div class="row">
        <div>
          <label>Firstname *</label>
          <input type="text" name="firstname" required>
        </div>
        <div>
          <label>Lastname *</label>
          <input type="text" name="lastname" required>
        </div>
      </div>

      <label>Birthdate</label>
      <input type="date" name="birthdate">

      <label>Username *</label>
      <input type="text" name="username" required maxlength="50">

      <label>Password *</label>
      <input type="password" name="password" required minlength="4">

      <label>Role *</label>
      <select name="role" required>
        <option value="encoder">encoder</option>
        <option value="admin">admin</option>
      </select>

      <button type="submit">Register</button>
    </form>

    <div class="links">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
