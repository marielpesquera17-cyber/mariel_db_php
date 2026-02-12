<?php
require_once "auth.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Categories</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; }
    .topbar { display:flex; justify-content: space-between; align-items:center; }
    .nav { display:flex; gap:10px; }
    .btn { display:inline-block; padding:10px 14px; border:1px solid #444; border-radius:6px; text-decoration:none; color:#111; }
    .btn:hover { background:#f2f2f2; }
    .panel { border: 1px solid #ccc; border-radius: 8px; padding: 22px; margin-top: 18px; }
  </style>
</head>
<body>
  <div class="topbar">
    <div class="nav">
      <a class="btn" href="dashboard.php">Dashboard</a>
      <a class="btn" href="categories.php">Categories</a>
      <a class="btn" href="products.php">Products</a>
    </div>
    <a class="btn" href="logout.php">Logout</a>
  </div>

  <div class="panel">
    <h2>Categories</h2>
    <p>Placeholder page (protected). Add your CRUD here.</p>
  </div>
</body>
</html>
