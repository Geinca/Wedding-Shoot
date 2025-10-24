<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM our_work WHERE id = $id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $location = $_POST['location'];
    $slug = $_POST['slug'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../assets/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $row['image'];
    }

    $stmt = $conn->prepare("UPDATE our_work SET title=?, location=?, image=?, slug=? WHERE id=?");
    $stmt->bind_param("ssssi", $title, $location, $image, $slug, $id);
    $stmt->execute();

    header("Location: manage_our_work.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Work</title>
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
      <h2>Edit Work</h2>
      <a href="manage_our_work.php" class="btn btn-secondary">Back to Works</a>
    </div>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
      </div>
      <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($row['location']); ?>" required>
      </div>
      <div class="mb-3">
        <label>Slug</label>
        <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($row['slug']); ?>" required>
      </div>
      <div class="mb-3">
        <label>Image (Leave blank to keep existing)</label><br>
        <img src="../Assets/<?php echo htmlspecialchars($row['image']); ?>" width="100" class="mb-2"><br>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <button type="submit" class="btn btn-success">Update</button>
      <a href="manage_our_work.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>

</body>
</html>
