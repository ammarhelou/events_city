<?php
require_once 'db.php';
$team = [
  ['name' => 'محمد عمار الحلو', 'id' => 'mohamad_ammar_224454'],
  ['name' => 'غالية الجمل', 'id' => 'ghalia_259765'],
  ['name' => 'زينة فتينة', 'id' => 'ziena_187633'],
  ['name' => 'عبد الله النحلاوي', 'id' => 'abdullah_242734'],
];
?>
<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About - City Events Guide</title>
    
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
  <h1 class="section-title mb-3">About the Guide</h1>
  <p class="lead">Our mission is to make it easy to discover and share local events across culture, sports, music, and family activities.</p>

  <h2 class="h4 mt-4">Team & Partners</h2>
  <div class="row g-3">
    <?php foreach ($team as $m): ?>
    <div class="col-md-3">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><?php echo h($m['name']); ?></h5>
          <p class="mb-0"><span class="badge bg-primary">ID: <?php echo h($m['id']); ?></span></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <h2 class="h4 mt-4">Submission Policy</h2>
  <p>Only public, legal, and family-friendly events are accepted. We may edit submitted descriptions for clarity and length.</p>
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
