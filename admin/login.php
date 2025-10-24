<?php
session_start();
require_once '../db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ?");
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_assoc();
  $stmt->close();
  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_username'] = $user['username'];
    header('Location: dashboard.php'); exit;
  } else { $error = 'Invalid credentials.'; }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/styles.css">
</head><body class="bg-light">
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5">
  <div class="card shadow-sm"><div class="card-body">
    <h1 class="h4 mb-3">Admin Login</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo h($error); ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="admin" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" value="admin" required></div>
      <button class="btn btn-primary w-100">Sign in</button>
    </form>
    <div class="text-secondary small mt-3">Default credentials: admin / admin</div>
  </div></div>
</div></div></div>
</body></html>
