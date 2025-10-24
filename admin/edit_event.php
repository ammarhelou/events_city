<?php
require_once 'auth.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $mysqli->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();
$error = '';
if (!$event) { die('Event not found'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $category = trim($_POST['category'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $event_date = trim($_POST['event_date'] ?? '');
  $image = trim($_POST['image'] ?? '');
  if ($title === '' || $description === '' || $category === '' || $location === '' || $event_date === '') {
    $error = 'All fields except image are required.';
  } else {
    $stmt = $mysqli->prepare("UPDATE events SET title=?, description=?, category=?, location=?, event_date=?, image=? WHERE id=?");
    $stmt->bind_param('ssssssi', $title, $description, $category, $location, $event_date, $image, $id);
    $stmt->execute(); $stmt->close(); header('Location: dashboard.php'); exit;
  }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/styles.css">
</head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4">Edit Event</h1>
    <a href="dashboard.php" class="btn btn-outline-secondary">Back</a>
  </div>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo h($error); ?></div><?php endif; ?>
  <form method="POST" class="row g-3">
    <div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" value="<?php echo h($event['title']); ?>" required></div>
    <div class="col-md-6"><label class="form-label">Category</label><input class="form-control" name="category" value="<?php echo h($event['category']); ?>" required></div>
    <div class="col-md-6"><label class="form-label">Location</label><input class="form-control" name="location" value="<?php echo h($event['location']); ?>" required></div>
    <div class="col-md-6"><label class="form-label">Date</label><input type="date" class="form-control" name="event_date" value="<?php echo h($event['event_date']); ?>" required></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="5" name="description" required><?php echo h($event['description']); ?></textarea></div>
    <div class="col-12"><label class="form-label">Image URL (optional)</label><input class="form-control" name="image" value="<?php echo h($event['image']); ?>"></div>
    <div class="col-12"><button class="btn btn-primary">Save changes</button></div>
  </form>
</div>
</body></html>
