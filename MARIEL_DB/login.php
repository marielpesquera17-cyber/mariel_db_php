<?php
require_once "config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter username and password.";
    } else {
        // auth.php style: verify user
        $stmt = $mysqli->prepare("SELECT id, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user["password"])) {
            $error = "Invalid username or password.";
        } else {
            // success
            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["role"] = $user["role"];

            // update last access
            $stmt2 = $mysqli->prepare("UPDATE users SET date_access = NOW() WHERE id = ?");
            $stmt2->bind_param("i", $_SESSION["user_id"]);
            $stmt2->execute();
            $stmt2->close();

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; }
    .card { border: 1px solid #ccc; padding: 18px; border-radius: 8px; }
    label { display:block; margin-top: 10px; }
    input { width: 100%; padding: 10px; margin-top: 6px; }
    button { margin-top: 14px; padding: 10px 14px; cursor: pointer; }
    .msg-error { color: #b00020; margin-top: 10px; }
    .links { margin-top: 12px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>

    <?php if ($error): ?><div class="msg-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit">Login</button>
    </form>

    <div class="links">
      No account yet? <a href="register.php">Register</a>
    </div>
  </div>
</body>
</html>
