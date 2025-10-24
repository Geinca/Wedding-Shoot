<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';
$result = $conn->query("SELECT * FROM wedding_moments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Wedding Moments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
      body {
          margin: 0;
          font-family: Arial, sans-serif;
      }
      .main-content {
          margin-left: 220px; /* space for sidebar */
          padding: 20px;
      }
  </style>
</head>
<body class="bg-light">
<?php include 'sidebar.php'; ?>

<div class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Wedding Moments</h2>
    <a href="add_moment.php" class="btn btn-success">+ Add Moment</a>
  </div>

  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Description</th>
        <th>Image</th>
        <th>Icon</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo substr($row['description'], 0, 80) . '...'; ?></td>
          <td><img src="../Assets/<?php echo $row['image']; ?>" width="80"></td>
          <td><i class="fas <?php echo $row['icon']; ?>"></i></td>
          <td>
            <a href="edit_moment.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="delete_moment.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
