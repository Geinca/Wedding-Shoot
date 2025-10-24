<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM wedding_moments WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $features = $_POST['features'];
    $icon = $_POST['icon'];
    $number = $_POST['number'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../assets/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $row['image'];
    }

    $stmt = $conn->prepare("UPDATE wedding_moments SET title=?, description=?, features=?, image=?, icon=?, number=? WHERE id=?");
    $stmt->bind_param("sssssii", $title, $description, $features, $image, $icon, $number, $id);
    $stmt->execute();

    header("Location: manage_moments.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Wedding Moment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
    }
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        height: 100%;
        background-color: #343a40;
        padding-top: 20px;
    }
    .sidebar a {
        display: block;
        color: #fff;
        padding: 10px 20px;
        text-decoration: none;
    }
    .sidebar a:hover {
        background-color: #495057;
    }
    .main-content {
        margin-left: 220px;
        padding: 20px;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <?php include 'sidebar.php'; ?>

  <!-- Main Content -->
  <div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Edit Wedding Moment</h2>
      <a href="manage_moments.php" class="btn btn-secondary">Back to Moments</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="mt-4">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" required><?php echo $row['description']; ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Features (comma-separated)</label>
        <input type="text" name="features" value="<?php echo $row['features']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Icon</label>
        <input type="text" name="icon" value="<?php echo $row['icon']; ?>" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control">
        <small>Current: <?php echo $row['image']; ?></small>
      </div>
      <div class="mb-3">
        <label class="form-label">Number</label>
        <input type="number" name="number" value="<?php echo $row['number']; ?>" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Update Moment</button>
      <a href="manage_moments.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>

</body>
</html>
