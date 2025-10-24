<?php
require_once 'auth.php';
$res = $mysqli->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/styles.css">
</head><body>
<nav class="navbar navbar-dark bg-dark mb-4"><div class="container">
  <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
  <div class="d-flex gap-2">
    <a href="add_event.php" class="btn btn-outline-light btn-sm">Add Event</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div></nav>
<div class="container">
  <div class="card shadow-sm"><div class="card-body">
    <h1 class="h4 mb-3">Events</h1>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Location</th><th>Date</th><th>Image</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($events as $e): ?>
          <tr>
            <td><?php echo intval($e['id']); ?></td>
            <td><?php echo h($e['title']); ?></td>
            <td><span class="badge bg-secondary"><?php echo h($e['category']); ?></span></td>
            <td><?php echo h($e['location']); ?></td>
            <td><?php echo h($e['event_date']); ?></td>
            <td><?php echo $e['image'] ? '<img src=\"../'.h($e['image']).'\" width=\"60\"/>' : ''; ?></td>
            <td class="d-flex gap-2">
              <a href="edit_event.php?id=<?php echo intval($e['id']); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="delete_event.php?id=<?php echo intval($e['id']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this event?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>
</div>
</body></html>
