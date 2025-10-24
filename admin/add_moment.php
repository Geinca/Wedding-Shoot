<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $features = $_POST['features'];
    $icon = $_POST['icon'];
    $number = $_POST['number'];

    $image = $_FILES['image']['name'];
    $target = "../assets/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $stmt = $conn->prepare("INSERT INTO wedding_moments (title, description, features, image, icon, number) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $title, $description, $features, $image, $icon, $number);
    $stmt->execute();
    header("Location: manage_moments.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Wedding Moment</title>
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
      <h2>Add Wedding Moment</h2>
      <a href="manage_moments.php" class="btn btn-secondary">Back to Moments</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="mt-4">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Features (comma-separated)</label>
        <input type="text" name="features" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Icon (FontAwesome class, e.g., fa-ring)</label>
        <input type="text" name="icon" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Number (e.g., 01, 02...)</label>
        <input type="number" name="number" class="form-control">
      </div>
      <button type="submit" class="btn btn-success">Add Moment</button>
      <a href="manage_moments.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>

</body>
</html>
