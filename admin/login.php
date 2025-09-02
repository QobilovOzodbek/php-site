<?php
session_start();
if (!empty($_SESSION['admin_logged'])) { header("Location: dashboard.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = trim($_POST['password'] ?? '');
  // Demo: admin / 12345
  $validUser = "admin";
  $validHash = password_hash("12345", PASSWORD_DEFAULT); // bir martalik sessiya tekshiruvi uchun

  if ($u === $validUser && password_verify($p, $validHash)) {
    $_SESSION['admin_logged'] = true;
    header("Location: dashboard.php"); exit;
  } else $error = "Login yoki parol noto‘g‘ri.";
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/gh/startbootstrap/startbootstrap-sb-admin-2@master/dist/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-xl-5 col-lg-6 col-md-8">
      <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-4">
          <div class="text-center mb-3"><h1 class="h4 text-gray-900">Admin panelga kirish</h1></div>
          <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
          <form method="post">
            <div class="mb-3"><input class="form-control" name="username" placeholder="Login" required></div>
            <div class="mb-3"><input type="password" class="form-control" name="password" placeholder="Parol" required></div>
            <button class="btn btn-primary w-100">Kirish</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body></html>
