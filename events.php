<?php
require_once 'db.php';
$category = $_GET['category'] ?? '';
$date = $_GET['date'] ?? '';

$query = "SELECT id, title, category, location, event_date, image, LEFT(description, 160) AS excerpt FROM events WHERE 1=1";
$params = []; $types = "";
if ($category !== '') { $query .= " AND category = ?"; $params[] = $category; $types .= "s"; }
if ($date !== '') { $query .= " AND event_date = ?"; $params[] = $date; $types .= "s"; }
$query .= " ORDER BY event_date ASC";
$stmt = $mysqli->prepare($query);
if ($types !== "") { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$cats_res = $mysqli->query("SELECT DISTINCT category FROM events ORDER BY category ASC");
$cats = $cats_res ? $cats_res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events - City Events Guide</title>
    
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
  <h1 class="mb-4 section-title">All Events</h1>
  <form id="filterForm" class="row g-3 mb-4" method="GET">
    <div class="col-md-4">
      <label class="form-label">Category</label>
      <select class="form-select" name="category">
        <option value="">All</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?php echo h($c['category']); ?>" <?php echo ($category === $c['category'] ? 'selected' : ''); ?>>
            <?php echo h($c['category']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control" value="<?php echo h($date); ?>">
    </div>
    <div class="col-md-4 d-flex align-items-end gap-2">
      <button class="btn btn-primary" type="submit">Filter</button>
      <a href="events.php" class="btn btn-outline-secondary">Reset</a>
    </div>
  </form>

  <div class="row g-3">
    <?php if (count($events) === 0): ?>
      <div class="col-12"><div class="alert alert-info">No events found.</div></div>
    <?php endif; ?>
    <?php foreach ($events as $e): ?>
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
