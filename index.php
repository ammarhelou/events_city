<?php
require_once 'db.php';

$today = new DateTime();
$week = (clone $today)->modify('+7 days')->format('Y-m-d');
$today_str = $today->format('Y-m-d');

$stmt = $mysqli->prepare("SELECT id, title, category, location, event_date, image, LEFT(description, 140) AS excerpt FROM events WHERE event_date BETWEEN ? AND ? ORDER BY event_date ASC LIMIT 6");
$stmt->bind_param('ss', $today_str, $week);
$stmt->execute();
$highlighted = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$res = $mysqli->query("SELECT id, title, category, location, event_date, image, LEFT(description, 120) AS excerpt FROM events ORDER BY created_at DESC, event_date DESC LIMIT 9");
$latest = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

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
    <title>City Events Guide - Home</title>
    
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


<header class="hero py-5 mb-4 border-bottom">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold">Find great events in your city</h1>
        <p class="lead text-secondary">Culture, sports, music, family activities and more — all in one guide.</p>
        <a href="events.php" class="btn btn-primary btn-lg">Browse Events</a>
      </div>
      <div class="col-lg-5">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner rounded-4 shadow">
            <div class="carousel-item active">
              <img src="assets/img/placeholder.png" class="d-block w-100" alt="Slide 1">
              <div class="carousel-caption d-none d-md-block"><h5>Featured this week</h5></div>
            </div>
            <div class="carousel-item"><img src="assets/img/placeholder.png" class="d-block w-100" alt="Slide 2"></div>
            <div class="carousel-item"><img src="assets/img/placeholder.png" class="d-block w-100" alt="Slide 3"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<main class="container">
  <section class="mb-5">
    <h2 class="section-title mb-3">Team Members (IDs on homepage as required)</h2>
    <div class="row g-3">
      <?php foreach ($team as $m): ?>
      <div class="col-12 col-md-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title"><?php echo h($m['name']); ?></h5>
            <p class="card-text mb-0"><span class="badge bg-primary">ID: <?php echo h($m['id']); ?></span></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="mb-5">
    <h2 class="section-title mb-3">Featured this week</h2>
    <div class="row g-3">
      <?php if (count($highlighted) === 0): ?>
        <div class="col-12"><div class="alert alert-info">No events this week yet.</div></div>
      <?php endif; ?>
      <?php foreach ($highlighted as $e): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="<?php echo h($e['image'] ?: 'assets/img/placeholder.png'); ?>" class="card-img-top" alt="Event image">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo h($e['title']); ?></h5>
            <span class="badge bg-secondary mb-2"><?php echo h($e['category']); ?></span>
            <p class="card-text text-secondary small mb-2"><?php echo h($e['location']); ?> — <?php echo h($e['event_date']); ?></p>
            <p class="card-text flex-grow-1"><?php echo h($e['excerpt']); ?>...</p>
            <a href="event.php?id=<?php echo intval($e['id']); ?>" class="btn btn-outline-primary mt-auto">Details</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="mb-5">
    <h2 class="section-title mb-3">Latest Events</h2>
    <div class="row g-3">
      <?php foreach ($latest as $e): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="<?php echo h($e['image'] ?: 'assets/img/placeholder.png'); ?>" class="card-img-top" alt="Event image">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo h($e['title']); ?></h5>
            <span class="badge bg-secondary mb-2"><?php echo h($e['category']); ?></span>
            <p class="card-text text-secondary small mb-2"><?php echo h($e['location']); ?> — <?php echo h($e['event_date']); ?></p>
            <p class="card-text flex-grow-1"><?php echo h($e['excerpt']); ?>...</p>
            <a href="event.php?id=<?php echo intval($e['id']); ?>" class="btn btn-outline-primary mt-auto">Details</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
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
