<?php
require_once 'db.php';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if ($name === '' || $email === '' || strpos($email, '@') === false || strlen($message) < 5) {
    $error = 'Please fill the form correctly.';
  } else { $success = true; }
}
?>
<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - City Events Guide</title>
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/styles.css">
<script defer src="assets/js/main.js"></script>

  </head>
  <body>
    <div class="form-check form-switch position-fixed dark-toggle">
      <input class="form-check-input" type="checkbox" role="switch" id="darkToggle">
      <label class="form-check-label" for="darkToggle">Dark</label>
    </div>
    
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">City Events Guide</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample07" aria-controls="navbarsExample07" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample07">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
      <div class="d-flex">
        <a class="btn btn-outline-light btn-sm" href="admin/login.php">Admin</a>
      </div>
    </div>
  </div>
</nav>


<main class="container py-4">
  <h1 class="section-title mb-3">Contact Us</h1>
  <div id="contactAlert" class="alert d-none"></div>
  <?php if ($success): ?><div class="alert alert-success">Your message has been sent. Thank you!</div><?php elseif ($error): ?><div class="alert alert-danger"><?php echo h($error); ?></div><?php endif; ?>

  <form id="contactForm" method="POST" class="row g-3">
    <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required minlength="2"></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="col-12"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="5" required minlength="5"></textarea></div>
    <div class="col-12"><button class="btn btn-primary">Send</button></div>
  </form>

  <div class="mt-4">
    <p class="mb-1"><strong>General Email:</strong> hello@cityevents.example</p>
    <p class="mb-0"><strong>Social:</strong> Twitter / Facebook / Instagram</p>
  </div>
</main>

<footer class="bg-dark text-light mt-5">
  <div class="container py-4">
    <div class="row">
      <div class="col-md-6">
        <h5 class="fw-bold">City Events Guide</h5>
        <p class="mb-0">Discover and share local happenings around you.</p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="mb-1">Contact: support@cityevents.example</p>
        <div class="d-flex gap-2 justify-content-md-end">
          <a class="text-decoration-none badge bg-secondary" href="#">Twitter</a>
          <a class="text-decoration-none badge bg-secondary" href="#">Facebook</a>
          <a class="text-decoration-none badge bg-secondary" href="#">Instagram</a>
        </div>
      </div>
    </div>
    <div class="text-center pt-3 small text-secondary">© 2025 City Events Guide — All rights reserved.</div>
  </div>
</footer>
<a href="#" class="btn btn-primary rounded-circle shadow scroll-top" id="scrollTopBtn" aria-label="Scroll to top">↑</a>

  </body>
</html>
