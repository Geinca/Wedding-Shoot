<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db_connect.php'; // Database connection

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM inquiries WHERE id = $id");
    header("Location: wedding_inquiries.php");
    exit;
}

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'] === 'contacted' ? 'contacted' : 'pending';
    $conn->query("UPDATE inquiries SET status='$status' WHERE id=$id");
    header("Location: wedding_inquiries.php");
    exit;
}

$result = $conn->query("SELECT * FROM wedding_inquiries ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Wedding Inquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
        }

        /* Sidebar width */
        .status-pending {
            color: #ff9800;
            font-weight: 600;
        }

        .status-contacted {
            color: #28a745;
            font-weight: 600;
        }

        .table-container {
            width: 100%;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?> <!-- Include the sidebar -->

    <div class="main-content">
        <div class="table-container">
            <h2 class="mb-4">📋 Wedding Inquiries</h2>

            <div style="overflow-x:auto;">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Couple</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Venue</th>
                            <th>Wedding Date</th>
                            <th>Coverage</th>
                            <th>Ceremonies</th>
                            <th>Haldi Details</th>
                            <th>Mehndi Details</th>
                            <th>Baraat Details</th>
                            <th>Prewedding Details</th>
                            <th>Reception Details</th>
                            <th>Albums</th>
                            <th>Budget</th>
                            <th>Guests</th>
                            <th>Message</th>
                            <th>Consent</th>
                            <th>Submitted At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['couple_names']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['venue']) ?></td>
                                <td><?= htmlspecialchars($row['wedding_date']) ?></td>
                                <td><?= htmlspecialchars($row['coverage']) ?></td>
                                <td><?= htmlspecialchars($row['ceremonies']) ?></td>
                                <td><?= htmlspecialchars($row['haldi_details']) ?></td>
                                <td><?= htmlspecialchars($row['mehndi_details']) ?></td>
                                <td><?= htmlspecialchars($row['baraat_details']) ?></td>
                                <td><?= htmlspecialchars($row['prewedding_details']) ?></td>
                                <td><?= htmlspecialchars($row['reception_details']) ?></td>
                                <td><?= htmlspecialchars($row['albums']) ?></td>
                                <td><?= htmlspecialchars($row['budget']) ?></td>
                                <td><?= htmlspecialchars($row['guests']) ?></td>
                                <td><?= htmlspecialchars($row['message']) ?></td>
                                <td><?= htmlspecialchars($row['consent']) ?></td>
                                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                                <td>
                                    <a href="view_inquiry.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                    <a href="?status=<?= $row['status'] === 'pending' ? 'contacted' : 'pending' ?>&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                        <?= $row['status'] === 'pending' ? 'Mark Contacted' : 'Mark Pending' ?>
                                    </a>
                                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this inquiry?')" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>