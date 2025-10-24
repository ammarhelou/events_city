<?php
require_once 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $mysqli->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();
$related = [];
if ($event) {
  $stmt = $mysqli->prepare("SELECT id, title, category, location, event_date, image FROM events WHERE category=? AND id<>? ORDER BY event_date ASC LIMIT 3");
  $stmt->bind_param("si", $event['category'], $id);
  $stmt->execute();
  $related = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
}
?>
<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Details - City Events Guide</title>
    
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
  <?php if (!$event): ?>
    <div class="alert alert-danger">Event not found.</div>
  <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <img src="<?php echo h($event['image'] ?: 'assets/img/placeholder.png'); ?>" class="card-img-top" alt="Event image">
          <div class="card-body">
            <h1 class="card-title"><?php echo h($event['title']); ?></h1>
            <div class="d-flex gap-2 align-items-center mb-2">
              <span class="badge bg-secondary"><?php echo h($event['category']); ?></span>
              <span class="text-secondary small"><?php echo h($event['location']); ?> — <?php echo h($event['event_date']); ?></span>
            </div>
            <p class="card-text"><?php echo nl2br(h($event['description'])); ?></p>
            <div class="d-flex gap-2">
              <a class="btn btn-primary" href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=<?php echo urlencode($event['title']); ?>&dates=<?php echo $event['event_date'].'/'.$event['event_date']; ?>&details=<?php echo urlencode($event['description']); ?>&location=<?php echo urlencode($event['location']); ?>" target="_blank" rel="noopener">Add to Calendar</a>
              <a class="btn btn-outline-secondary" href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out this event: ' . $event['title']); ?>" target="_blank" rel="noopener">Share</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <h3 class="section-title mb-3">Related Events</h3>
        <?php if (count($related) === 0): ?>
          <div class="alert alert-info">No related events.</div>
        <?php endif; ?>
        <div class="vstack gap-3">
          <?php foreach ($related as $r): ?>
          <a class="text-decoration-none" href="event.php?id=<?php echo intval($r['id']); ?>">
            <div class="card shadow-sm">
              <div class="row g-0 align-items-center">
                <div class="col-4">
                  <img src="<?php echo h($r['image'] ?: 'assets/img/placeholder.png'); ?>" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-8">
                  <div class="card-body py-2">
                    <div class="fw-semibold"><?php echo h($r['title']); ?></div>
                    <div class="small text-secondary"><?php echo h($r['event_date']); ?></div>
                  </div>
                </div>
              </div>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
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
