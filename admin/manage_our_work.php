<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php';

// Fetch all works
$result = $conn->query("SELECT * FROM our_work ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Our Work</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
      body {
          margin: 0;
          font-family: Arial, sans-serif;
      }
      .main-content {
          margin-left: 220px; /* Adjust based on sidebar width */
          padding: 20px;
      }
  </style>
</head>
<body class="bg-light">

<?php include 'sidebar.php'; ?> <!-- Include your sidebar -->

<div class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Our Work</h2>
    <a href="add_work.php" class="btn btn-primary">+ Add New Work</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Location</th>
        <th>Slug</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['location']); ?></td>
          <td><?php echo htmlspecialchars($row['slug']); ?></td>
          <td><img src="../Assets/<?php echo htmlspecialchars($row['image']); ?>" width="100"></td>
          <td>
            <a href="edit_work.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="delete_work.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
